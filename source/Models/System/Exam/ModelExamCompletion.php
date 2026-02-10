<?php

namespace Source\Models\System\Exam;

use Source\Core\Model;

/**
 * Class ModelExamCompletion
 * Representa registros da tabela `exam_completions`
 *
 * Tabela: exam_completions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id -> students.id
 * FK: exam_id -> exams.id
 */
class ModelExamCompletion extends Model
{
    public function __construct()
    {
        parent::__construct(
            "exam_completions",
            ["id"],
            ["student_id", "exam_id"]
        );
    }

    /**
     * Inicializa o registro de conclusao de prova
     */
    public function bootstrap(
        int $studentId,
        int $examId,
        ?string $completedAt = null
    ): self {
        $this->student_id = $studentId;
        $this->exam_id = $examId;

        if (!empty($completedAt)) {
            $this->completed_at = $completedAt;
        }

        return $this;
    }

    /**
     * Verifica se o aluno concluiu determinada prova
     */
    public function hasCompletion(int $studentId, int $examId): bool
    {
        $completion = $this->find(
            "student_id = :s AND exam_id = :e",
            "s={$studentId}&e={$examId}"
        )->fetch();

        return !empty($completion);
    }

    /**
     * Lista as provas concluidas pelo aluno
     */
    public function findByStudent(int $studentId, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$studentId}", $columns)
            ->order("completed_at DESC")
            ->fetch(true);
    }
}
