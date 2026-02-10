<?php

namespace Source\Models\System\Engagement;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelEngagement
 * Gerencia registros da tabela `engagement`
 *
 * Tabela: engagement
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 */
class ModelEngagement extends Model
{
    public function __construct()
    {
        parent::__construct("engagement", ["id"], ["student_id", "date"]);
    }

    /**
     * Preenche dados principais de engajamento
     */
    public function bootstrap(int $student_id, string $date, int $seconds = 0): ?self
    {
        if ($seconds < 0) {
            $this->message()->warning("Os segundos de engajamento não podem ser negativos.");
            return null;
        }

        $this->student_id = $student_id;
        $this->date       = $date;
        $this->seconds    = $seconds;

        return $this;
    }

    /**
     * Relacionamento: aluno
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Busca engajamento por aluno em uma data
     */
    public function findByStudentDate(int $student_id, string $date, string $columns = "*"): ?self
    {
        $find = $this->find(
            "student_id = :student_id AND date = :date",
            "student_id={$student_id}&date={$date}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Lista engajamento de um aluno (ordenado por data)
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("date DESC")
            ->fetch(true);
    }

    /**
     * Incrementa tempo de engajamento em segundos
     */
    public function addTime(int $seconds): bool
    {
        if ($seconds <= 0) {
            $this->message()->warning("O tempo a ser adicionado deve ser positivo.");
            return false;
        }

        $this->seconds = (int)$this->seconds + $seconds;
        return $this->save();
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if ($this->seconds < 0) {
            $this->message()->warning("Os segundos de engajamento não podem ser negativos.");
            return false;
        }

        return parent::save();
    }
}
