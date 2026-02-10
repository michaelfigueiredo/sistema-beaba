<?php

namespace Source\Models\System\Attempt;

use Source\Core\Model;
use Source\Models\System\Exam\ModelExam;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelAttempt
 * Gerencia registros da tabela `attempts`
 *
 * Tabela: attempts
 * PK: id (BIGINT UNSIGNED AI)
 * FKs:
 *   - exam_id → exams.id (CASCADE)
 *   - student_id → students.id (CASCADE)
 */
class ModelAttempt extends Model
{
    public function __construct()
    {
        parent::__construct("attempts", ["id"], ["exam_id", "student_id", "score", "passed"]);
    }

    /**
     * Preenche dados principais de uma tentativa
     */
    public function bootstrap(
        int $exam_id,
        int $student_id,
        ?string $finished_at = null,
        int $score = 0,
        bool $passed = false,
        ?string $answers = null
    ): ?self {
        $this->exam_id = $exam_id;
        $this->student_id = $student_id;
        $this->score = $score;
        $this->passed = $passed ? 1 : 0;
        $this->answers = $answers;
        $this->finished_at = $finished_at;

        return $this;
    }

    /**
     * Relacionamento: retorna o exame desta tentativa
     */
    public function exam(): ?ModelExam
    {
        if (empty($this->exam_id)) {
            return null;
        }

        return (new ModelExam())->findById($this->exam_id);
    }

    /**
     * Relacionamento: retorna o aluno desta tentativa
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }

        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Atualiza tentativa com score e respostas
     */
    public function completeAttempt(int $score, bool $passed, ?string $answers = null): bool
    {
        if (empty($this->id)) {
            return false;
        }

        $this->score = $score;
        $this->passed = $passed ? 1 : 0;
        $this->answers = $answers;
        $this->finished_at = date("Y-m-d H:i:s");

        return $this->save();
    }
}
