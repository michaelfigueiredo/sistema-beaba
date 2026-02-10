<?php
declare(strict_types=1);

namespace Source\Services\Exams;

use DateTimeImmutable;
use Source\Models\System\Exam\ModelExam;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Attempt\ModelAttempt;
use Source\Services\Exams\DTO\StartExamCommand;
use Source\Services\Exams\DTO\StartExamResult;
use Source\Services\Exams\Exceptions\StartExamException;
use Throwable;

/**
 * Caso de uso: Iniciar uma tentativa de exame
 */
final class StartExam
{
    public function handle(StartExamCommand $command): StartExamResult
    {
        try {
            // 1. Verifica se exame existe
            $exam = (new ModelExam())->findById($command->examId);
            if (!$exam) {
                throw new StartExamException("Exame não encontrado.");
            }

            // 2. Carrega aulas do módulo
            $lessons = (new ModelLesson())
                ->find("module_id = :m", "m={$exam->module_id}")
                ->fetch(true) ?? [];

            // 3. Carrega aulas concluídas pelo aluno
            $completed = (new ModelLessonCompletion())
                ->find("student_id = :s", "s={$command->studentId}")
                ->fetch(true) ?? [];

            $completedIds = array_map(fn($c) => $c->lesson_id, $completed);

            // 4. Verifica se todas as aulas foram concluídas
            foreach ($lessons as $lesson) {
                if (!in_array($lesson->id, $completedIds, true)) {
                    return new StartExamResult(
                        allowed: false,
                        attemptId: null,
                        startedAt: null,
                        reason: "Ainda há aulas pendentes para concluir antes do exame."
                    );
                }
            }

            // 5. Cria tentativa
            $attempt = (new ModelAttempt())->bootstrap(
                $command->examId,
                $command->studentId
            );

            if (!$attempt || !$attempt->save()) {
                throw new StartExamException("Erro ao criar tentativa.");
            }

            return new StartExamResult(
                allowed: true,
                attemptId: (int) $attempt->id,
                startedAt: new DateTimeImmutable(),
                reason: null
            );

        } catch (Throwable $e) {
            throw new StartExamException(
                "Erro ao iniciar exame: " . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
