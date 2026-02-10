<?php
declare(strict_types=1);

namespace Source\Services\Learning;

use Source\Models\System\Module\ModelModule;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Services\Learning\DTO\UnlockExamGateCommand;
use Source\Services\Learning\DTO\UnlockExamGateResult;
use Source\Services\Learning\Exceptions\UnlockExamGateException;
use Throwable;

/**
 * Caso de uso: Verificar se todas as aulas foram concluídas
 * para liberar o exame do módulo
 */
final class UnlockExamGate
{
    public function handle(UnlockExamGateCommand $command): UnlockExamGateResult
    {
        try {
            // 1. Verifica se módulo existe
            $module = (new ModelModule())->findById($command->moduleId);
            if (!$module) {
                throw new UnlockExamGateException("Módulo não encontrado.");
            }

            // 2. Buscar todas as aulas do módulo
            $lessons = (new ModelLesson())->find(
                "module_id = :m",
                "m={$command->moduleId}"
            )->order("ord ASC")->fetch(true) ?? [];

            if (empty($lessons)) {
                throw new UnlockExamGateException("Nenhuma aula encontrada para este módulo.");
            }

            // 3. Buscar conclusões do aluno
            $completed = (new ModelLessonCompletion())->find(
                "student_id = :s",
                "s={$command->studentId}"
            )->fetch(true) ?? [];

            $completedIds = array_map(fn($c) => $c->lesson_id, $completed);

            // 4. Verificar faltantes
            $missing = [];
            foreach ($lessons as $lesson) {
                if (!in_array($lesson->id, $completedIds, true)) {
                    $missing[] = (int) $lesson->id;
                }
            }

            $unlocked = count($missing) === 0;

            return new UnlockExamGateResult(
                unlocked: $unlocked,
                missingLessons: $missing
            );

        } catch (Throwable $e) {
            throw new UnlockExamGateException(
                "Erro ao verificar liberação de exame: " . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
