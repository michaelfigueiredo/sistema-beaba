<?php

namespace Source\Models\System\Transaction;

use Source\Core\Model;
use Source\Models\System\Wallet\ModelWallet;

/**
 * Class ModelTransaction
 * Gerencia registros da tabela `transactions`
 *
 * Tabela: transactions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: wallet_id → wallets.id (CASCADE)
 */
class ModelTransaction extends Model
{
    /** Tipos de transação */
    public const TYPE_EARNED = "earned";
    public const TYPE_SPENT  = "spent";

    /** Razões possíveis */
    public const REASON_LESSON_COMPLETE   = "lesson_complete";
    public const REASON_EXAM_PASS         = "exam_pass";
    public const REASON_TEST_PASS         = "test_pass";
    public const REASON_MISSION_REWARD    = "mission_reward";
    public const REASON_PURCHASE_ITEM     = "purchase_item";
    public const REASON_IA_CONVERSION     = "ia_conversion";
    public const REASON_ADMIN_ADJUSTMENT  = "admin_adjustment";
    public const REASON_OTHER             = "other";

    /** Listas legíveis */
    private static array $types = [
        self::TYPE_EARNED => "Recebido",
        self::TYPE_SPENT  => "Gasto"
    ];

    private static array $reasons = [
        self::REASON_LESSON_COMPLETE  => "Conclusão de lição",
        self::REASON_EXAM_PASS        => "Aprovação em prova",
        self::REASON_TEST_PASS        => "Aprovação em teste de absorção",
        self::REASON_MISSION_REWARD   => "Recompensa de missão",
        self::REASON_PURCHASE_ITEM    => "Compra de item",
        self::REASON_IA_CONVERSION    => "Conversão para créditos IA",
        self::REASON_ADMIN_ADJUSTMENT => "Ajuste administrativo",
        self::REASON_OTHER            => "Outro"
    ];

    public function __construct()
    {
        parent::__construct("transactions", ["id"], ["wallet_id", "type", "amount_ds", "reason"]);
    }

    /**
     * Preenche dados principais da transação
     */
    public function bootstrap(
        int $wallet_id,
        string $type,
        float $amount_ds,
        string $reason = self::REASON_OTHER,
        ?string $meta = null
    ): ?self {
        if (!array_key_exists($type, self::$types)) {
            $this->message()->warning("Tipo de transação inválido.");
            return null;
        }

        if ($amount_ds <= 0) {
            $this->message()->warning("O valor da transação deve ser maior que zero.");
            return null;
        }

        if (!array_key_exists($reason, self::$reasons)) {
            $reason = self::REASON_OTHER;
        }

        if (!empty($meta) && !is_json($meta)) {
            $this->message()->warning("O campo meta deve ser JSON válido.");
            return null;
        }

        $this->wallet_id = $wallet_id;
        $this->type      = $type;
        $this->amount_ds = number_format($amount_ds, 2, ".", "");
        $this->reason    = $reason;
        $this->meta      = $meta;

        return $this;
    }

    /**
     * Relacionamento: carteira
     */
    public function wallet(): ?ModelWallet
    {
        if (empty($this->wallet_id)) {
            return null;
        }
        return (new ModelWallet())->findById($this->wallet_id);
    }

    /**
     * Busca transações por carteira
     */
    public function findByWallet(int $wallet_id, string $columns = "*"): ?array
    {
        return $this->find("wallet_id = :wallet_id", "wallet_id={$wallet_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Retorna listas de domínio
     */
    public static function getTypes(): array
    {
        return self::$types;
    }

    public static function getReasons(): array
    {
        return self::$reasons;
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha todos os campos obrigatórios.");
            return false;
        }

        if (!array_key_exists($this->type, self::$types)) {
            $this->message()->warning("Tipo de transação inválido.");
            return false;
        }

        if ($this->amount_ds <= 0) {
            $this->message()->warning("O valor da transação deve ser maior que zero.");
            return false;
        }

        if (!array_key_exists($this->reason, self::$reasons)) {
            $this->reason = self::REASON_OTHER;
        }

        if (!empty($this->meta) && !is_json($this->meta)) {
            $this->message()->warning("O campo meta deve ser JSON válido.");
            return false;
        }

        return parent::save();
    }
}
