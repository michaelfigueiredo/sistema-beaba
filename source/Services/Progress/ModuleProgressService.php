<?php

declare(strict_types=1);

namespace Source\Services\Progress;

use Source\Models\System\Module\ModelModule;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Exam\ModelExam;
use Source\Models\System\Attempt\ModelAttempt;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Progress\ModelProgressSnapshot;
use PDOException;

/**
 * Class ModuleProgressService
 *
 * Responsible for managing the learning module progression flow.
 * Handles state evaluation, completion updates and next-module unlocking.
 */
class ModuleProgressService
{
    /**
     * Get current module status for a student
     *
     * @param int $studentId
     * @param int $moduleId
     * @return string one of: locked|available|ready_for_exam|completed
     */
    public function getStatus(int $studentId, int $moduleId): string
    {
        $module = (new ModelModule())->findById($moduleId);
        if (!$module) {
            return "locked";
        }

        // SEMPRE verifica se o modulo atual esta completo PRIMEIRO
        if ($this->isModuleCompleted($studentId, $moduleId)) {
            return "completed";
        }

        // Se nao e o primeiro modulo, verifica se o anterior esta completo
        if ((int)$module->ordination > 1) {
            $previous = (new ModelModule())
                ->find("track_id = :t AND ordination = :o", "t={$module->track_id}&o=" . ($module->ordination - 1))
                ->fetch();

            if ($previous && !$this->isModuleCompleted($studentId, (int)$previous->id)) {
                return "locked";
            }
        }

        // Verifica se todas as aulas foram concluidas
        if ($this->areLessonsCompleted($studentId, $moduleId)) {
            return "ready_for_exam";
        }

        return "available";
    }

    /**
     * Check if the student has completed a module
     * A module is completed when:
     * 1. All lessons are watched AND
     * 2. Test is taken AND PASSED (>= 70%)
     *
     * Se o aluno não passou no teste, o módulo permanece como "ready_for_exam"
     * para permitir que ele refaça o teste.
     */
    public function isModuleCompleted(int $studentId, int $moduleId): bool
    {
        // 1. Verifica se todas as aulas foram assistidas
        if (!$this->areLessonsCompleted($studentId, $moduleId)) {
            return false;
        }

        // 2. Verifica se o teste foi executado E se passou (>= 70%)
        $testAttempt = (new ModelTestAttempt())
            ->find(
                "student_id = :s AND module_id = :m AND finished_at IS NOT NULL",
                "s={$studentId}&m={$moduleId}"
            )
            ->order("created_at DESC")
            ->fetch();

        // Módulo completo = Aulas assistidas + Teste aprovado (passed = 1)
        // Se não passou no teste, retorna false para permitir refazer
        return !empty($testAttempt) && (bool)$testAttempt->passed;
    }

    /**
     * Check if the student has attempted the test (regardless of pass/fail)
     *
     * @param int $studentId
     * @param int $moduleId
     * @return bool
     */
    public function hasAttemptedTest(int $studentId, int $moduleId): bool
    {
        $testAttempt = (new ModelTestAttempt())
            ->find(
                "student_id = :s AND module_id = :m AND finished_at IS NOT NULL",
                "s={$studentId}&m={$moduleId}"
            )
            ->fetch();

        return !empty($testAttempt);
    }

    /**
     * Check if all lessons in a specific module are completed
     */
    public function areLessonsCompleted(int $studentId, int $moduleId): bool
    {
        // Busca todas as aulas do modulo
        $lessons = (new ModelLesson())
            ->find("module_id = :m", "m={$moduleId}")
            ->fetch(true);

        if (empty($lessons)) {
            return false;
        }

        $totalLessons = count($lessons);
        $lessonIds = array_map(fn($lesson) => (int)$lesson->id, $lessons);

        // Conta quantas aulas deste modulo especifico foram concluidas
        $completedCount = 0;
        foreach ($lessonIds as $lessonId) {
            $completion = (new ModelLessonCompletion())
                ->find(
                    "student_id = :s AND lesson_id = :l",
                    "s={$studentId}&l={$lessonId}"
                )
                ->fetch();

            if ($completion) {
                $completedCount++;
            }
        }

        return $completedCount >= $totalLessons;
    }

    /**
     * Mark module as completed and unlock next one
     */
    public function completeModule(int $studentId, int $moduleId): bool
    {
        try {
            $module = (new ModelModule())->findById($moduleId);
            if (!$module) {
                return false;
            }

            $this->updateSnapshot($studentId, (int)$module->track_id, $moduleId, 'completed');
            $this->unlockNextModule($studentId, (int)$module->track_id, (int)$module->ordination);

            return true;
        } catch (PDOException $e) {
            // TODO: implement logging system (log service exists)
            return false;
        }
    }

    /**
     * Unlock next module within the same track
     */
    public function unlockNextModule(int $studentId, int $trackId, int $currentOrder): void
    {
        $next = (new ModelModule())
            ->find("track_id = :t AND ordination = :o", "t={$trackId}&o=" . ($currentOrder + 1))
            ->fetch();

        if ($next) {
            $this->updateSnapshot($studentId, $trackId, (int)$next->id, 'available');
        }
    }

    /**
     * Update progress snapshot (status record) for student
     */
    public function updateSnapshot(
        int $studentId,
        int $trackId,
        int $moduleId,
        string $status
    ): bool {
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

        $snapshot->last_event_at = date('Y-m-d H:i:s');

        return $snapshot->save();
    }
}
