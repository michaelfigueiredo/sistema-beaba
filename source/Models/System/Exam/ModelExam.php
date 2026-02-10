<?php

namespace Source\Models\System\Exam;

use Source\Core\Model;
use Source\Models\System\Module\ModelModule;

/**
 * Class ModelExam
 * Gerencia registros da tabela `exams`
 *
 * Tabela: exams
 * PK: id (BIGINT UNSIGNED AI)
 * FK: module_id → modules.id (CASCADE)
 */
class ModelExam extends Model
{
    public function __construct()
    {
        parent::__construct("exams", ["id", "deleted_at"], ["module_id", "total_points", "passing_score"]);
    }

    /**
     * Preenche dados principais da prova
     */
    public function bootstrap(
        int $module_id,
        int $total_points,
        int $passing_score
    ): ?self {
        if ($total_points <= 0) {
            $this->message()->warning("O total de pontos deve ser maior que zero.");
            return null;
        }

        if ($passing_score > $total_points) {
            $this->message()->warning("A nota mínima não pode ser maior que o total de pontos.");
            return null;
        }

        $this->module_id = $module_id;
        $this->total_points = $total_points;
        $this->passing_score = $passing_score;

        return $this;
    }

    /**
     * Busca provas por módulo
     */
    public function findByModule(int $module_id, string $columns = "*"): ?array
    {
        return $this->find("module_id = :module_id", "module_id={$module_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Relacionamento: retorna o módulo desta prova
     */
    public function module(): ?ModelModule
    {
        if (empty($this->module_id)) {
            return null;
        }

        return (new ModelModule())->findById($this->module_id);
    }

    /**
     * Soft delete
     */
    public function softDelete(): bool
    {
        if (empty($this->id)) {
            return false;
        }

        $this->deleted_at = date("Y-m-d H:i:s");
        return $this->save();
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: módulo, total de pontos e nota mínima.");
            return false;
        }

        if ($this->total_points <= 0) {
            $this->message()->warning("O total de pontos deve ser maior que zero.");
            return false;
        }

        if ($this->passing_score > $this->total_points) {
            $this->message()->warning("A nota mínima não pode ser maior que o total de pontos.");
            return false;
        }

        return parent::save();
    }
}
