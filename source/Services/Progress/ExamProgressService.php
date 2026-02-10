<?php

declare(strict_types=1);

namespace Source\Services\Progress;

use Source\Models\System\Exam\ModelExam;
use Source\Models\System\Attempt\ModelAttempt;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;
use PDOException;

/**
 * Class ExamProgressService
 *
 * Handles exam attempts, evaluation and module completion logic.
 */
class ExamProgressService
{
    private ModuleProgressService $moduleProgressService;

    public function __construct()
    {
        $this->moduleProgressService = new ModuleProgressService();
    }

    /**
     * Register an exam attempt for the student and evaluate score.
     *
     * @param int $studentId
     * @param int $examId
     * @param int $score
     * @return bool True if exam passed and module completed.
     */
    public function submitExam(int $studentId, int $examId, int $score): bool
    {
        try {
            $exam = (new ModelExam())->findById($examId);
            if (!$exam) {
                return false;
            }

            // Save attempt
            $attempt = new ModelAttempt();
            $attempt->student_id = $studentId;
            $attempt->exam_id = $examId;
            $attempt->score = $score;
            $attempt->created_at = date('Y-m-d H:i:s');
            $attempt->save();

            // Evaluate result
            if ($score >= (int)$exam->passing_score) {
                $module = (new ModelModule())->findById((int)$exam->module_id);

                if ($module) {
                    // Mark as completed and unlock next
                    $this->moduleProgressService->completeModule($studentId, (int)$module->id);
                    return true;
                }
            } else {
                // Update snapshot as failed attempt
                $this->updateSnapshot($studentId, (int)$exam->module_id, 'failed');
            }

            return false;
        } catch (PDOException $e) {
            // TODO: log exception details securely
            return false;
        }
    }

    /**
     * Evaluate whether a student has passed a specific exam
     *
     * @param int $studentId
     * @param int $examId
     * @return bool
     */
    public function evaluateAttempt(int $studentId, int $examId): bool
    {
        $exam = (new ModelExam())->findById($examId);
        if (!$exam) {
            return false;
        }

        $latestAttempt = (new ModelAttempt())
            ->find("student_id = :s AND exam_id = :e", "s={$studentId}&e={$examId}")
            ->order("created_at DESC")
            ->fetch();

        return $latestAttempt && $latestAttempt->score >= (int)$exam->passing_score;
    }

    /**
     * Get aggregated attempt stats (count, avg, best)
     */
    public function getAttemptStats(int $studentId, int $examId): ?array
    {
        $attempts = (new ModelAttempt())
            ->find("student_id = :s AND exam_id = :e", "s={$studentId}&e={$examId}")
            ->fetch(true);

        if (!$attempts) {
            return null;
        }

        $scores = array_map(fn($a) => (int)$a->score, $attempts);
        return [
            'total_attempts' => count($scores),
            'best_score' => max($scores),
            'average_score' => round(array_sum($scores) / count($scores), 2),
        ];
    }

    /**
     * Update snapshot status manually (used on fail)
     */
    private function updateSnapshot(int $studentId, int $moduleId, string $status): bool
    {
        $snapshot = (new ModelProgressSnapshot())
            ->find("student_id = :s AND module_id = :m", "s={$studentId}&m={$moduleId}")
            ->fetch();

        if (!$snapshot) {
            $snapshot = new ModelProgressSnapshot();
            $snapshot->student_id = $studentId;
            $snapshot->module_id = $moduleId;
        }

        $snapshot->status = $status;
        $snapshot->updated_at = date('Y-m-d H:i:s');

        return $snapshot->save();
    }
}
