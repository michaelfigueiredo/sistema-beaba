<?php

declare(strict_types=1);

namespace Source\Services\Progress;

use PDOException;
use Source\Support\Log;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;

/**
 * Class LessonProgressService
 *
 * Handles lesson completion logic for students and triggers module progress updates.
 */
class LessonProgressService
{
    private ModuleProgressService $moduleProgressService;

    public function __construct()
    {
        $this->moduleProgressService = new ModuleProgressService();
    }

    /**
     * Mark a lesson as completed for a student.
     *
     * @param int $studentId
     * @param int $lessonId
     * @return bool
     */
    public function markLessonCompleted(int $studentId, int $lessonId): bool
    {
        try {
            $lesson = (new ModelLesson())->findById($lessonId);
            if (!$lesson) {
                return false;
            }

            // Check if already completed
            $existing = (new ModelLessonCompletion())
                ->find("student_id = :s AND lesson_id = :l", "s={$studentId}&l={$lessonId}")
                ->fetch();

            if ($existing) {
                // Already marked
                return true;
            }


            // Register completion
            $completion = new ModelLessonCompletion();
            $completion->student_id = $studentId;
            $completion->lesson_id = $lessonId;
            $completion->completed_at = date('Y-m-d H:i:s');
            if(!$completion->save()) {
                return false;
            }


            // Update module progress snapshot
            $this->updateSnapshot($studentId, (int)$lesson->module_id, (int)$lesson->id);

            // If all lessons done, mark module as ready for exam
            if ($this->moduleProgressService
                ->areLessonsCompleted($studentId, (int)$lesson->module_id, (int)$lesson->id)) {

                $this->moduleProgressService->updateSnapshot(
                    $studentId,
                    (int)$lesson->track_id,
                    (int)$lesson->module_id,
                    'ready_for_exam'
                );
            }

            return true;
            
        } catch (PDOException $e) {

            (new Log(CONF_LOG_KEY))->log(
                "[LessonProgressService][markLessonCompleted]",
                [
                    "fail" => $e->getMessage(),
                    "line" => __LINE__
                ]);
            // TODO: log exception
            return false;
        }
    }

    /**
     * Update lesson progress snapshot (percentage within the module)
     * Calcula progresso com peso: 40% aulas + 30% teste + 30% exame
     *
     * @param int $studentId
     * @param int $moduleId
     * @param int $lessonId
     * @return void
     */
    private function updateSnapshot(int $studentId, int $moduleId, int $lessonId): void
    {
        $lessonModel = new ModelLesson();
        $lessonCompletionModel = new ModelLessonCompletion();

        // Conta total de aulas do módulo
        $totalLessons = $lessonModel->find("module_id = :m", "m={$moduleId}")->count();

        // Conta aulas concluídas DESTE módulo
        $lessons = $lessonModel->find("module_id = :m", "m={$moduleId}")->fetch(true);
        $lessonIds = array_map(fn($l) => (int)$l->id, $lessons ?: []);

        $completedCount = 0;
        foreach ($lessonIds as $lid) {
            $completion = $lessonCompletionModel
                ->find("student_id = :s AND lesson_id = :l", "s={$studentId}&l={$lid}")
                ->fetch();
            if ($completion) {
                $completedCount++;
            }
        }

        /** @var ModelProgressSnapshot $snapshot */
        $snapshot = (new ModelProgressSnapshot())
            ->find("student_id = :s AND module_id = :m", "s={$studentId}&m={$moduleId}")
            ->fetch();

        if (!$snapshot) {
            $snapshot = new ModelProgressSnapshot();
            $snapshot->student_id = $studentId;
            $snapshot->module_id = $moduleId;
            $snapshot->exams_passed = 0;
            $snapshot->total_points = 0;
            $snapshot->progress_percent = 0.00;
        }

        $snapshot->lessons_done = $completedCount;

        // Calcula progresso total baseado nas aulas concluídas
        // Cada aula representa uma porcentagem do total do módulo
        $progressPercent = $totalLessons > 0 ? ($completedCount / $totalLessons) * 100 : 0;
        $progressPercent = round($progressPercent, 2);
        $snapshot->progress_percent = min(100.0, $progressPercent);
        $snapshot->last_event_at = date('Y-m-d H:i:s');

        if (!$snapshot->save()) {
            (new Log(CONF_LOG_KEY))->log(
                "Nao foi possivel registrar a conclusao da aula.",
                [
                    "fail" => $snapshot->fail(),
                    "line" => __LINE__
                ]
            );
        }
    }
}
