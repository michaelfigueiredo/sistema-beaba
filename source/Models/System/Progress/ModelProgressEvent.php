<?php

namespace Source\Models\System\Progress;

use Source\Core\Model;

/**
 * Class ModelProgressEvent
 * Representa registros da tabela `progress_events`
 *
 * Tabela: progress_events
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id -> students.id
 * FK: module_id -> modules.id (opcional)
 */
class ModelProgressEvent extends Model
{
    public function __construct()
    {
        parent::__construct(
            "progress_events",
            ["id"],
            ["student_id", "event_type"]
        );
    }

    /**
     * Inicializa os dados basicos do evento de progresso
     */
    public function bootstrap(
        int $studentId,
        string $eventType,
        ?int $moduleId = null,
        ?int $referenceId = null,
        float $weight = 1.0,
        ?string $completedAt = null
    ): self {
        $this->student_id = $studentId;
        $this->event_type = $eventType;
        $this->module_id = $moduleId;
        $this->reference_id = $referenceId;
        $this->weight = $weight;

        if (!empty($completedAt)) {
            $this->completed_at = $completedAt;
        }

        return $this;
    }

    /**
     * Recupera eventos por aluno
     */
    public function findByStudent(int $studentId, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$studentId}", $columns)
            ->order("completed_at DESC")
            ->fetch(true);
    }

    /**
     * Recupera eventos por aluno e modulo
     */
    public function findByStudentAndModule(
        int $studentId,
        int $moduleId,
        string $columns = "*"
    ): ?array {
        return $this->find(
            "student_id = :student_id AND module_id = :module_id",
            "student_id={$studentId}&module_id={$moduleId}",
            $columns
        )
            ->order("completed_at DESC")
            ->fetch(true);
    }

    /**
     * Recupera o ultimo evento registrado para o aluno
     */
    public function latestForStudent(int $studentId, string $columns = "*"): ?self
    {
        return $this->find("student_id = :student_id", "student_id={$studentId}", $columns)
            ->order("completed_at DESC")
            ->limit(1)
            ->fetch();
    }

    /**
     * Valida e normaliza dados antes de salvar
     */
    public function save(): bool
    {
        if (isset($this->weight) && $this->weight < 0) {
            $this->message()->warning("O peso do evento nao pode ser negativo.");
            return false;
        }

        return parent::save();
    }
}
