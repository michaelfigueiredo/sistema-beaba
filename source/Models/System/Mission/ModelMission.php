<?php

namespace Source\Models\System\Mission;

use Source\Core\Model;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelMission
 * Gerencia registros da tabela `missions`
 *
 * Tabela: missions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: school_id → schools.id (CASCADE)
 */
class ModelMission extends Model
{
    public function __construct()
    {
        parent::__construct("missions", ["id"], ["school_id", "title", "rules"]);
    }

    /**
     * Preenche dados principais da missão
     */
    public function bootstrap(
        int $school_id,
        string $title,
        string $rules,
        float $reward_ds = 0.00,
        bool $weekly = false
    ): ?self {
        if (trim($title) === "") {
            $this->message()->warning("O título da missão é obrigatório.");
            return null;
        }

        if (!is_json($rules)) {
            $this->message()->warning("As regras da missão devem estar em formato JSON válido.");
            return null;
        }

        if ($reward_ds < 0) {
            $this->message()->warning("A recompensa não pode ser negativa.");
            return null;
        }

        $this->school_id = $school_id;
        $this->title     = trim($title);
        $this->rules     = $rules;
        $this->reward_ds = number_format($reward_ds, 2, ".", "");
        $this->weekly    = $weekly ? 1 : 0;

        return $this;
    }

    /**
     * Relacionamento: escola
     */
    public function school(): ?ModelSchool
    {
        if (empty($this->school_id)) {
            return null;
        }
        return (new ModelSchool())->findById($this->school_id);
    }

    /**
     * Busca missões de uma escola
     */
    public function findBySchool(int $school_id, string $columns = "*"): ?array
    {
        return $this->find("school_id = :school_id", "school_id={$school_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: escola, título e regras.");
            return false;
        }

        if (!is_json($this->rules)) {
            $this->message()->warning("As regras devem estar em formato JSON válido.");
            return false;
        }

        if ($this->reward_ds < 0) {
            $this->message()->warning("A recompensa não pode ser negativa.");
            return false;
        }

        return parent::save();
    }
}
