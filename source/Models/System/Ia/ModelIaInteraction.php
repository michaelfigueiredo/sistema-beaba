<?php

namespace Source\Models\System\Ia;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelIaInteraction
 * Gerencia registros da tabela `ia_interactions`
 *
 * Tabela: ia_interactions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 */
class ModelIaInteraction extends Model
{
    /** Modos suportados */
    public const MODE_DUVIDA      = "duvida";
    public const MODE_REVISAO     = "revisao";
    public const MODE_MINI_TRILHA = "mini_trilha";

    /** Status do processamento */
    public const STATUS_PROCESSING = "processing";
    public const STATUS_COMPLETED  = "completed";
    public const STATUS_FAILED     = "failed";

    /** Listas legíveis */
    private static array $modes = [
        self::MODE_DUVIDA      => "Dúvida",
        self::MODE_REVISAO     => "Revisão",
        self::MODE_MINI_TRILHA => "Mini Trilha",
    ];

    private static array $statuses = [
        self::STATUS_PROCESSING => "Processando",
        self::STATUS_COMPLETED  => "Concluído",
        self::STATUS_FAILED     => "Falhou",
    ];

    public function __construct()
    {
        parent::__construct(
            "ia_interactions",
            ["id"],
            ["student_id", "mode"] // credits_spent/tokens podem iniciar em 0
        );
    }

    /**
     * Preenche dados principais da interação IA
     */
    public function bootstrap(
        int $student_id,
        string $mode,
        int $credits_spent = 0,
        int $tokens = 0,
        string $status = self::STATUS_PROCESSING,
        ?string $guardrail_flags = null,
        int $rewarded = 0
    ): ?self {
        $mode   = trim($mode);
        $status = trim($status);

        if (!array_key_exists($mode, self::$modes)) {
            $this->message()->warning("Modo de interação inválido.");
            return null;
        }

        if (!array_key_exists($status, self::$statuses)) {
            $this->message()->warning("Status de interação inválido.");
            return null;
        }

        if ($credits_spent < 0 || $tokens < 0) {
            $this->message()->warning("Créditos e tokens não podem ser negativos.");
            return null;
        }

        if (!empty($guardrail_flags) && !is_json($guardrail_flags)) {
            $this->message()->warning("Guardrail flags deve ser um JSON válido.");
            return null;
        }

        $this->student_id      = $student_id;
        $this->mode            = $mode;
        $this->credits_spent   = $credits_spent;
        $this->tokens          = $tokens;
        $this->status          = $status;
        $this->guardrail_flags = $guardrail_flags;
        $this->rewarded        = $rewarded;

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
     * Busca interações por aluno (mais recentes primeiro)
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Última interação de um aluno
     */
    public function findLastByStudent(int $student_id, string $columns = "*"): ?self
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("created_at DESC")
            ->limit(1)
            ->fetch();
    }

    /**
     * Atualiza status da interação
     */
    public function setStatus(string $status): bool
    {
        if (!array_key_exists($status, self::$statuses)) {
            $this->message()->warning("Status inválido.");
            return false;
        }
        $this->status = $status;
        return $this->save();
    }

    /**
     * Marca como recompensada
     */
    public function markAsRewarded(): bool
    {
        if (empty($this->id)) {
            return false;
        }
        $this->rewarded = 1;
        return $this->save();
    }

    /**
     * Verifica se já foi recompensada
     */
    public function isRewarded(): bool
    {
        return (int)($this->rewarded ?? 0) === 1;
    }

    /**
     * Listas de domínio
     */
    public static function getModes(): array
    {
        return self::$modes;
    }

    public static function getStatuses(): array
    {
        return self::$statuses;
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Aluno e modo são obrigatórios.");
            return false;
        }

        if (!array_key_exists($this->mode, self::$modes)) {
            $this->message()->warning("Modo de interação inválido.");
            return false;
        }

        if (!array_key_exists($this->status, self::$statuses)) {
            $this->message()->warning("Status de interação inválido.");
            return false;
        }

        if ((int)$this->credits_spent < 0 || (int)$this->tokens < 0) {
            $this->message()->warning("Créditos e tokens não podem ser negativos.");
            return false;
        }

        if (!empty($this->guardrail_flags) && !is_json($this->guardrail_flags)) {
            $this->message()->warning("Guardrail flags deve ser um JSON válido.");
            return false;
        }

        return parent::save();
    }
}
