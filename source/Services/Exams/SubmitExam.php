<?php
declare(strict_types=1);

namespace Source\Services\Exams;

use DateTimeImmutable;
use Source\Core\Connect;
use Source\Models\System\Attempt\ModelAttempt;
use Source\Models\System\Exam\ModelExam;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Services\Exams\DTO\SubmitExamCommand;
use Source\Services\Exams\DTO\SubmitExamResult;
use Source\Services\Exams\Exceptions\SubmitExamException;
use Throwable;

/**
 * Caso de uso: Submeter e corrigir um exame
 */
final class SubmitExam
{
    public function handle(SubmitExamCommand $command): SubmitExamResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        try {
            // 1. Carrega tentativa
            $attempt = (new ModelAttempt())->findById($command->attemptId);
            if (!$attempt) {
                throw new SubmitExamException("Tentativa não encontrada.");
            }

            // 2. Verifica se já finalizada
            if (!empty($attempt->finished_at)) {
                throw new SubmitExamException("Tentativa já foi finalizada.");
            }

            // 3. Carrega exame
            $exam = (new ModelExam())->findById($attempt->exam_id);
            if (!$exam) {
                throw new SubmitExamException("Exame não encontrado.");
            }

            // 4. Corrige prova (simplificação: soma respostas corretas)
            $feedback = [];
            $score = 0;
            foreach ($command->answers as $questionId => $answer) {
                // regra fictícia: se resposta == "correct", soma ponto
                $correct = ($answer === "correct");
                $feedback[$questionId] = [
                    "answer" => $answer,
                    "correct" => $correct
                ];
                if ($correct) {
                    $score++;
                }
            }

            // normaliza score proporcional ao total de pontos
            $maxQuestions = max(1, count($command->answers));
            $normalizedScore = (int) round(($score / $maxQuestions) * $exam->total_points);

            $passed = $normalizedScore >= $exam->passing_score;

            // 5. Completa tentativa
            $attempt->completeAttempt(
                score: $normalizedScore,
                passed: $passed,
                answers: json_encode($command->answers, JSON_UNESCAPED_UNICODE)
            );

            // 6. Recompensa se aprovado
            $earnedDs = 0;
            $walletBalance = 0;
            if ($passed) {
                $wallet = (new ModelWallet())->find("student_id = :s", "s={$attempt->student_id}")->fetch();
                if (!$wallet) {
                    $wallet = (new ModelWallet())->bootstrap($attempt->student_id, 0.00);
                    $wallet->save();
                }

                $earnedDs = 50; // regra de negócio: 50 D$ por aprovação
                $wallet->balance_ds += $earnedDs;
                $wallet->save();

                // registrar transação
                (new ModelTransaction())->bootstrap(
                    wallet_id: $wallet->id,
                    type: ModelTransaction::TYPE_EARNED,
                    amount_ds: $earnedDs,
                    reason: ModelTransaction::REASON_EXAM_PASS,
                    meta: json_encode([
                        "exam_id"    => $exam->id,
                        "attempt_id" => $attempt->id
                    ], JSON_UNESCAPED_UNICODE)
                )->save();


                $walletBalance = (int) $wallet->balance_ds;
            }

            $pdo->commit();

            return new SubmitExamResult(
                score: $normalizedScore,
                passed: $passed,
                earnedDs: $earnedDs,
                walletBalance: $walletBalance,
                feedback: $feedback
            );

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw new SubmitExamException(
                "Erro ao submeter exame: " . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
