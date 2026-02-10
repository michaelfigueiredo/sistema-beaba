<?php
declare(strict_types=1);

namespace Source\Services\Learning;

use DateTimeImmutable;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Services\Learning\DTO\CompleteLessonCommand;
use Source\Services\Learning\DTO\CompleteLessonResult;
use Source\Services\Learning\Exceptions\CompleteLessonException;
use Throwable;

/**
 * Caso de uso: Concluir uma aula
 */
final class CompleteLesson
{
    public function handle(CompleteLessonCommand $command): CompleteLessonResult
    {
        try {
            // 1. Verifica se aula existe
            $lesson = (new ModelLesson())->findById($command->lessonId);
            if (!$lesson) {
                throw new CompleteLessonException("Aula não encontrada.");
            }

            // 2. Idempotência: já concluída?
            $completion = (new ModelLessonCompletion())->find(
                "student_id = :s AND lesson_id = :l",
                "s={$command->studentId}&l={$command->lessonId}"
            )->fetch();

            if ($completion) {
                $wallet = (new ModelWallet())->find("student_id = :s", "s={$command->studentId}")->fetch();
                return new CompleteLessonResult(
                    success: true,
                    earnedDs: 0,
                    walletBalance: $wallet?->balance_ds ?? 0,
                    moduleProgress: 100, // simplificado
                    forecastEndAt: null,
                    message: "Aula já concluída anteriormente."
                );
            }

            // 3. Registra conclusão
            (new ModelLessonCompletion())->bootstrap(
                $command->studentId,
                $command->lessonId,
                new DateTimeImmutable()
            )?->save();

            // 4. Premia aluno (10 D$ fixo como exemplo)
            $wallet = (new ModelWallet())->find("student_id = :s", "s={$command->studentId}")->fetch();
            if ($wallet) {
                $wallet->balance_ds += 10;
                $wallet->save();
            }

            // 5. Atualiza progresso (simplificado)
            $progress = (new ModelProgressSnapshot())->find(
                "student_id = :s AND module_id = :m",
                "s={$command->studentId}&m={$lesson->module_id}"
            )->fetch();
            if ($progress) {
                $progress->lessons_done++;
                $progress->save();
            }

            return new CompleteLessonResult(
                success: true,
                earnedDs: 10,
                walletBalance: $wallet?->balance_ds ?? 0,
                moduleProgress: $progress?->lessons_done ?? 0,
                forecastEndAt: $progress?->forecast_end_at,
                message: "Aula concluída com sucesso."
            );

        } catch (Throwable $e) {
            throw new CompleteLessonException("Erro ao concluir aula: " . $e->getMessage(), 0, $e);
        }
    }
}
