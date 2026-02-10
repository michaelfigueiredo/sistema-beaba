<?php

namespace Source\Models\System\Exam;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelAttempt
 * Gerencia registros da tabela `attempts`
 *
 * Tabela: attempts
 * PK: id (BIGINT UNSIGNED AI)
 * FK: exam_id → exams.id (CASCADE)
 * FK: student_id → students.id (CASCADE)
 */
class ModelAttempt extends Model
{
    public function __construct()
    {
        parent::__construct("attempts", ["id"], ["exam_id", "student_id"]);
    }

    /**
     * Preenche dados principais da tentativa de prova
     */
    public function bootstrap(
        int $exam_id,
        int $student_id,
        int $score = 0,
        bool $passed = false,
        ?string $answers = null,
        ?string $finished_at = null
    ): ?self {
        if ($score < 0) {
            $this->message()->warning("A pontuação não pode ser negativa.");
            return null;
        }

        if (!empty($answers) && !is_json($answers)) {
            $this->message()->warning("As respostas devem estar em formato JSON válido.");
            return null;
        }

        $this->exam_id     = $exam_id;
        $this->student_id  = $student_id;
        $this->score       = $score;
        $this->passed      = $passed ? 1 : 0;
        $this->answers     = $answers;
        $this->finished_at = $finished_at;

        return $this;
    }

    /**
     * Relacionamentos
     */
    public function exam(): ?ModelExam
    {
        if (empty($this->exam_id)) {
            return null;
        }
        return (new ModelExam())->findById($this->exam_id);
    }

    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Busca tentativas por aluno e prova
     */
    public function findByStudentExam(int $student_id, int $exam_id, string $columns = "*"): ?array
    {
        return $this->find(
            "student_id = :student_id AND exam_id = :exam_id",
            "student_id={$student_id}&exam_id={$exam_id}",
            $columns
        )
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Última tentativa de um aluno em uma prova
     */
    public function findLastAttempt(int $student_id, int $exam_id, string $columns = "*"): ?self
    {
        return $this->find(
            "student_id = :student_id AND exam_id = :exam_id",
            "student_id={$student_id}&exam_id={$exam_id}",
            $columns
        )
            ->order("created_at DESC")
            ->limit(1)
            ->fetch();
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Aluno e prova são obrigatórios.");
            return false;
        }

        if ($this->score < 0) {
            $this->message()->warning("A pontuação não pode ser negativa.");
            return false;
        }

        if (!empty($this->answers) && !is_json($this->answers)) {
            $this->message()->warning("As respostas devem estar em formato JSON válido.");
            return false;
        }

        return parent::save();
    }
}
