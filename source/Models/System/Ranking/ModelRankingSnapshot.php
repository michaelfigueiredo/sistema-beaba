<?php

namespace Source\Models\System\Ranking;

use Source\Core\Model;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelRankingSnapshot
 * Gerencia registros da tabela `ranking_snapshots`
 *
 * Tabela: ranking_snapshots
 * PK: id (BIGINT UNSIGNED AI)
 * FK: school_id → schools.id (CASCADE)
 * UNIQUE: (school_id, scope, period)
 */
class ModelRankingSnapshot extends Model
{
    /** Escopos válidos */
    public const SCOPE_CLASS     = "class";
    public const SCOPE_SCHOOL    = "school";
    public const SCOPE_MUNICIPAL = "municipal";

    /** Lista legível */
    private static array $scopes = [
        self::SCOPE_CLASS     => "Turma",
        self::SCOPE_SCHOOL    => "Escola",
        self::SCOPE_MUNICIPAL => "Municipal"
    ];

    public function __construct()
    {
        parent::__construct(
            "ranking_snapshots",
            ["id"],
            ["school_id", "scope", "period", "info"]
        );
    }

    /**
     * Preenche dados principais do snapshot de ranking
     */
    public function bootstrap(
        int $school_id,
        string $scope,
        string $period,
        string $info
    ): ?self {
        $scope  = trim($scope);
        $period = trim($period);

        if (!array_key_exists($scope, self::$scopes)) {
            $this->message()->warning("Escopo de ranking inválido.");
            return null;
        }

        if (empty($period)) {
            $this->message()->warning("O período é obrigatório.");
            return null;
        }

        if (!is_json($info)) {
            $this->message()->warning("Os dados do snapshot devem ser um JSON válido.");
            return null;
        }

        $this->school_id = $school_id;
        $this->scope     = $scope;
        $this->period    = $period;
        $this->info      = $info;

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
     * Busca snapshot por escola + escopo + período
     */
    public function findBySchoolScopePeriod(
        int $school_id,
        string $scope,
        string $period,
        string $columns = "*"
    ): ?self {
        $find = $this->find(
            "school_id = :sid AND scope = :scope AND period = :period",
            "sid={$school_id}&scope={$scope}&period={$period}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Lista snapshots por escola
     */
    public function findBySchool(int $school_id, string $columns = "*"): ?array
    {
        return $this->find("school_id = :sid", "sid={$school_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Listas de domínio
     */
    public static function getScopes(): array
    {
        return self::$scopes;
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Escola, escopo, período e dados são obrigatórios.");
            return false;
        }

        if (!array_key_exists($this->scope, self::$scopes)) {
            $this->message()->warning("Escopo de ranking inválido.");
            return false;
        }

        if (empty($this->period)) {
            $this->message()->warning("O período é obrigatório.");
            return false;
        }

        if (!is_json($this->info)) {
            $this->message()->warning("Os dados do snapshot devem ser um JSON válido.");
            return false;
        }

        // evitar duplicidade (school_id + scope + period)
        if (!empty($this->id)) {
            $exists = $this->find(
                "school_id = :sid AND scope = :scope AND period = :period AND id != :id",
                "sid={$this->school_id}&scope={$this->scope}&period={$this->period}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe snapshot para este escopo e período.");
                return false;
            }
        } else {
            if ($this->findBySchoolScopePeriod($this->school_id, $this->scope, $this->period, "id")) {
                $this->message()->warning("Já existe snapshot para este escopo e período.");
                return false;
            }
        }

        return parent::save();
    }
}
