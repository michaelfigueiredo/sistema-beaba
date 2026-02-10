<?php

declare(strict_types=1);

namespace Source\Services\Tests;

use Source\Models\System\Module\ModelModule;
use Source\Models\System\Tests\ModelTest;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Exam\ModelExam;
use Source\Services\Tests\DTO\SubmitTestCommand;
use Source\Services\Tests\DTO\SubmitTestResult;
use Source\Services\Tests\Exceptions\SubmitTestException;
use Throwable;

/**
 * Caso de uso: Submeter e corrigir um teste de absorção
 *
 * Responsabilidades:
 * - Validar módulo e questões
 * - Corrigir respostas do estudante
 * - Registrar tentativa
 * - Conceder recompensa se aprovado
 */
final class SubmitTest
{
    /** @var int Recompensa em D$ para aprovação no teste */
    private const REWARD_DS_ON_PASS = 50;

    /**
     * Executa a submissão do teste de absorção
     *
     * @param SubmitTestCommand $command
     * @return SubmitTestResult
     * @throws SubmitTestException
     */
    public function handle(SubmitTestCommand $command): SubmitTestResult
    {
        try {
            // 1. Valida módulo
            $module = (new ModelModule())->findById($command->moduleId);
            if (!$module) {
                throw new SubmitTestException("Módulo não encontrado.");
            }

            // 2. Carrega questões do módulo
            $modelTest = new ModelTest();
            $questionsRaw = $modelTest->buscarPorModulo($command->moduleId);

            if (!$questionsRaw) {
                throw new SubmitTestException("Nenhuma questão encontrada para este módulo.");
            }

            // 3. Monta gabarito e calcula peso total
            $answerKey = $this->buildAnswerKey($questionsRaw);
            $totalWeight = array_sum(array_column($answerKey, "weight"));

            // 4. Corrige respostas e gera feedback
            [$score, $feedback] = $this->correctAnswers($command->answers, $answerKey);


            // 5. Calcula porcentagem e status de aprovação
            $percentage = $totalWeight > 0
                ? round(($score / $totalWeight) * 100, 2)
                : 0.0;

            $passed = $percentage >= ModelTestAttempt::PASSING_PERCENTAGE;

            // 6. Registra tentativa
            $attempt = $this->recordAttempt(
                moduleId: $command->moduleId,
                studentId: $command->studentId,
                totalWeight: $totalWeight,
                answers: $command->answers,
                score: $score,
                percentage: $percentage,
                passed: $passed
            );

            // 7. Atualiza progresso do módulo
            $this->updateModuleProgress(
                studentId: $command->studentId,
                moduleId: $command->moduleId,
                module: $module,
                passed: $passed
            );

            // 8. Concede recompensa se aprovado
            [$earnedDs, $walletBalance] = $this->rewardIfPassed(
                passed: $passed,
                studentId: $command->studentId,
                moduleId: $command->moduleId,
                attemptId: (int)$attempt->id,
                score: $score,
                percentage: $percentage
            );

            return new SubmitTestResult(
                attemptId: (int)$attempt->id,
                score: $score,
                totalWeight: $totalWeight,
                percentage: $percentage,
                passed: $passed,
                earnedDs: $earnedDs,
                walletBalance: $walletBalance,
                feedback: $feedback
            );

        } catch (SubmitTestException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new SubmitTestException(
                "Erro ao submeter teste: " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /**
     * Monta gabarito a partir das questões
     *
     * @param array $questionsRaw
     * @return array
     */
    private function buildAnswerKey(array $questionsRaw): array
    {
        $answerKey = [];

        foreach ($questionsRaw as $q) {
            $answers = json_decode($q->answers, true) ?? [];
            $correctAnswerId = null;

            foreach ($answers as $answer) {
                if ($answer["is_correct"] ?? false) {
                    $correctAnswerId = (int)$answer["id"];
                    break;
                }
            }

            $answerKey[(int)$q->id] = [
                "question_id"       => (int)$q->id,
                "weight"            => (int)$q->weight,
                "correct_answer_id" => $correctAnswerId
            ];
        }

        return $answerKey;
    }

    /**
     * Corrige as respostas do estudante
     *
     * @param array $studentAnswers
     * @param array $answerKey
     * @return array [score, feedback]
     */
    private function correctAnswers(array $studentAnswers, array $answerKey): array
    {
        $score = 0;
        $feedback = [];

        foreach ($studentAnswers as $questionId => $answerId) {
            $questionId = (int)$questionId;
            $answerId = (int)$answerId;

            if (!isset($answerKey[$questionId])) {
                continue;
            }

            $question = $answerKey[$questionId];
            $isCorrect = ($answerId === $question["correct_answer_id"]);

            if ($isCorrect) {
                $score += $question["weight"];
            }

            $feedback[$questionId] = [
                "question_id"       => $questionId,
                "student_answer_id" => $answerId,
                "correct_answer_id" => $question["correct_answer_id"],
                "is_correct"        => $isCorrect,
                "weight"            => $question["weight"]
            ];
        }

        return [$score, $feedback];
    }

    /**
     * Registra tentativa no banco de dados
     *
     * @param int $moduleId
     * @param int $studentId
     * @param int $totalWeight
     * @param array $answers
     * @param int $score
     * @param int $percentage
     * @param bool $passed
     * @return ModelTestAttempt
     * @throws SubmitTestException
     */
    private function recordAttempt(
        int $moduleId,
        int $studentId,
        int $totalWeight,
        array $answers,
        int $score,
        float $percentage,
        bool $passed
    ): ModelTestAttempt {
        $attempt = (new ModelTestAttempt())->bootstrap(
            moduleId: $moduleId,
            studentId: $studentId,
            totalWeight: $totalWeight,
            answers: $answers,
            score: $score,
            percentage: $percentage,
            passed: $passed
        );

        if (!$attempt) {
            throw new SubmitTestException("Erro ao criar registro de tentativa.");
        }

        if (!$attempt->save()) {
            var_dump($attempt->fail());
            $error = $attempt->message()->render();
            throw new SubmitTestException("Erro ao salvar tentativa: " . $error);
        }

        if (!$attempt->completeAttempt($score)) {
            $error = $attempt->message()->render();
            throw new SubmitTestException("Erro ao finalizar tentativa: " . $error);
        }

        return $attempt;
    }

    /**
     * Concede recompensa se o estudante foi aprovado
     *
     * @param bool $passed
     * @param int $studentId
     * @param int $moduleId
     * @param int $attemptId
     * @param int $score
     * @param float $percentage
     * @return array [earnedDs, walletBalance]
     * @throws SubmitTestException
     */
    private function rewardIfPassed(
        bool $passed,
        int $studentId,
        int $moduleId,
        int $attemptId,
        int $score,
        float $percentage
    ): array {
        if (!$passed) {
            return [0, 0];
        }

        $wallet = (new ModelWallet())->find(
            "student_id = :sid",
            "sid={$studentId}"
        )->fetch();

        if (!$wallet) {
            $wallet = (new ModelWallet())->bootstrap($studentId, 0.00);
            if (!$wallet->save()) {
                throw new SubmitTestException("Erro ao criar carteira.");
            }
        }

        $earnedDs = self::REWARD_DS_ON_PASS;
        $wallet->balance_ds += $earnedDs;

        if (!$wallet->save()) {
            throw new SubmitTestException("Erro ao atualizar saldo da carteira.");
        }

        $transaction = (new ModelTransaction())->bootstrap(
            wallet_id: (int)$wallet->id,
            type: ModelTransaction::TYPE_EARNED,
            amount_ds: $earnedDs,
            reason: ModelTransaction::REASON_TEST_PASS,
            meta: json_encode([
                "module_id"  => $moduleId,
                "attempt_id" => $attemptId,
                "score"      => $score,
                "percentage" => $percentage
            ], JSON_UNESCAPED_UNICODE)
        );

        if (!$transaction->save()) {
            throw new SubmitTestException("Erro ao registrar transação.");
        }

        return [$earnedDs, (int)$wallet->balance_ds];
    }

    /**
     * Atualiza o progresso do módulo após conclusão do teste
     *
     * @param int $studentId
     * @param int $moduleId
     * @param object $module
     * @param bool $passed
     * @return void
     * @throws SubmitTestException
     */
    private function updateModuleProgress(
        int $studentId,
        int $moduleId,
        object $module,
        bool $passed
    ): void {
        // Busca ou cria snapshot
        $snapshot = (new ModelProgressSnapshot())
            ->find("student_id = :s AND module_id = :m", "s={$studentId}&m={$moduleId}")
            ->fetch();

        if (!$snapshot) {
            $snapshot = new ModelProgressSnapshot();
            $snapshot->student_id = $studentId;
            $snapshot->module_id = $moduleId;
            $snapshot->lessons_done = 0;
            $snapshot->exams_passed = 0;
            $snapshot->total_points = 0;
            $snapshot->progress_percent = 0.00;
        }

        // Busca todas as aulas do módulo para recalcular corretamente
        $lessons = (new ModelLesson())
            ->find("module_id = :m", "m={$moduleId}")
            ->fetch(true);

        $totalLessons = count($lessons ?: []);
        $lessonIds = array_map(fn($l) => (int)$l->id, $lessons ?: []);

        // Conta quantas aulas foram realmente concluídas
        $completedCount = 0;
        foreach ($lessonIds as $lessonId) {
            $completion = (new ModelLessonCompletion())
                ->find("student_id = :s AND lesson_id = :l", "s={$studentId}&l={$lessonId}")
                ->fetch();
            if ($completion) {
                $completedCount++;
            }
        }

        // Atualiza contadores
        $snapshot->lessons_done = $completedCount;

        // Calcula progresso total do módulo baseado apenas nas aulas concluídas
        // O teste já foi executado ao chegar neste ponto, então consideramos 100% de progresso
        $progressPercent = $totalLessons > 0 ? ($completedCount / $totalLessons) * 100 : 0;
        $progressPercent = round($progressPercent, 2);
        $snapshot->progress_percent = min(100.0, $progressPercent);
        $snapshot->last_event_at = date('Y-m-d H:i:s');

        if (!$snapshot->save()) {
            throw new SubmitTestException("Erro ao atualizar progresso do módulo.");
        }
    }
}
