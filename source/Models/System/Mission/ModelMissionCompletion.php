<?php

namespace Source\Models\System\Mission;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelMissionCompletion
 * Gerencia registros da tabela `mission_completions`
 *
 * Tabela: mission_completions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: mission_id → missions.id (CASCADE)
 * FK: student_id → students.id (CASCADE)
 * UNIQUE: (mission_id, student_id)
 */
class ModelMissionCompletion extends Model
{
    public function __construct()
    {
        parent::__construct("mission_completions", ["id"], ["mission_id", "student_id"]);
    }

    /**
     * Preenche dados principais da conclusão de missão
     */
    public function bootstrap(int $mission_id, int $student_id): ?self
    {
        $this->mission_id = $mission_id;
        $this->student_id = $student_id;

        return $this;
    }

    /**
     * Busca conclusão por missão e aluno
     */
    public function findByMissionAndStudent(int $mission_id, int $student_id, string $columns = "*"): ?self
    {
        $find = $this->find(
            "mission_id = :mission_id AND student_id = :student_id",
            "mission_id={$mission_id}&student_id={$student_id}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Lista conclusões de uma missão
     */
    public function findByMission(int $mission_id, string $columns = "*"): ?array
    {
        return $this->find("mission_id = :mission_id", "mission_id={$mission_id}", $columns)
            ->order("completed_at DESC")
            ->fetch(true);
    }

    /**
     * Lista missões concluídas por um aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("completed_at DESC")
            ->fetch(true);
    }

    /**
     * Relacionamentos
     */
    public function mission(): ?ModelMission
    {
        if (empty($this->mission_id)) {
            return null;
        }
        return (new ModelMission())->findById($this->mission_id);
    }

    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Persistência com validação de unicidade
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Missão e aluno são obrigatórios.");
            return false;
        }

        // Evitar duplicação (mission_id + student_id)
        if (!empty($this->id)) {
            $exists = $this->find(
                "mission_id = :mission_id AND student_id = :student_id AND id != :id",
                "mission_id={$this->mission_id}&student_id={$this->student_id}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Este aluno já concluiu esta missão.");
                return false;
            }
        } else {
            if ($this->findByMissionAndStudent($this->mission_id, $this->student_id, "id")) {
                $this->message()->warning("Este aluno já concluiu esta missão.");
                return false;
            }
        }

        return parent::save();
    }
}
