<?php

namespace Source\Models\System\Report;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelParentReport
 * Gerencia registros da tabela `parent_reports`
 *
 * Tabela: parent_reports
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * UNIQUE: (student_id, period)
 */
class ModelParentReport extends Model
{
    public function __construct()
    {
        parent::__construct("parent_reports", ["id"], ["student_id", "period", "summary_pdf_url"]);
    }

    /**
     * Preenche dados principais do relatório para responsáveis
     */
    public function bootstrap(
        int $student_id,
        string $period,
        string $summary_pdf_url
    ): ?self {
        $period = trim($period);

        if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])$/", $period)) {
            $this->message()->warning("O período deve estar no formato YYYY-MM.");
            return null;
        }

        if (empty($summary_pdf_url) || !filter_var($summary_pdf_url, FILTER_VALIDATE_URL)) {
            $this->message()->warning("O link do relatório em PDF é inválido.");
            return null;
        }

        $this->student_id       = $student_id;
        $this->period           = $period;
        $this->summary_pdf_url  = $summary_pdf_url;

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
     * Busca relatório por aluno e período
     */
    public function findByStudentPeriod(int $student_id, string $period, string $columns = "*"): ?self
    {
        $find = $this->find(
            "student_id = :student_id AND period = :period",
            "student_id={$student_id}&period={$period}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Lista relatórios de um aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("period DESC")
            ->fetch(true);
    }

    /**
     * Persistência com validação extra
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Aluno, período e relatório são obrigatórios.");
            return false;
        }

        if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])$/", $this->period)) {
            $this->message()->warning("O período deve estar no formato YYYY-MM.");
            return false;
        }

        if (empty($this->summary_pdf_url) || !filter_var($this->summary_pdf_url, FILTER_VALIDATE_URL)) {
            $this->message()->warning("O link do relatório em PDF é inválido.");
            return false;
        }

        // evitar duplicidade (student_id + period)
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND period = :period AND id != :id",
                "student_id={$this->student_id}&period={$this->period}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe relatório para este aluno neste período.");
                return false;
            }
        } else {
            if ($this->findByStudentPeriod($this->student_id, $this->period, "id")) {
                $this->message()->warning("Já existe relatório para este aluno neste período.");
                return false;
            }
        }

        return parent::save();
    }
}
