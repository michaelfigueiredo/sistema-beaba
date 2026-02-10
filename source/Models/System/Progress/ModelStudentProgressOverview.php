<?php

namespace Source\Models\System\Progress;

use Source\Core\Model;

/**
 * Class ModelStudentProgressOverview
 * Representa a view `student_progress_overview`
 *
 * View de leitura com agregados de progresso por aluno e modulo.
 */
class ModelStudentProgressOverview extends Model
{
    public function __construct()
    {
        parent::__construct(
            "student_progress_overview",
            [],
            []
        );
    }

    /**
     * Busca agregados de progresso para um aluno
     */
    public function findByStudent(int $studentId, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$studentId}", $columns)
            ->order("total_points DESC")
            ->fetch(true);
    }

    /**
     * Busca o agregado de progresso para aluno e modulo
     */
    public function findByStudentAndModule(
        int $studentId,
        int $moduleId,
        string $columns = "*"
    ): ?self {
        return $this->find(
            "student_id = :student_id AND module_id = :module_id",
            "student_id={$studentId}&module_id={$moduleId}",
            $columns
        )->fetch();
    }

    /**
     * View somente leitura: impede operacoes de escrita
     */
    public function save(): bool
    {
        $this->message()->warning("student_progress_overview e uma view somente leitura.");
        return false;
    }

    public function destroy(): bool
    {
        $this->message()->warning("student_progress_overview e uma view somente leitura.");
        return false;
    }
}
