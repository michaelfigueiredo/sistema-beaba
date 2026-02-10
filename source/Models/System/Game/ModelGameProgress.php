<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameProgress
 * Log de eventos e histórico de transações do jogo
 *
 * Tabela: invest_progress
 */
class ModelGameProgress extends Model
{
    /** Constantes de Eventos */
    public static string $EVENT_DICE_ROLL      = 'dice_roll';
    public static string $EVENT_BUY_ASSET      = 'buy_asset';
    public static string $EVENT_SELL_ASSET     = 'sell_asset';
    public static string $EVENT_COLLECT_INCOME = 'collect_income';
    public static string $EVENT_WEEK_ADVANCE   = 'week_advance';
    public static string $EVENT_LUCK           = 'luck_event';
    public static string $EVENT_SETBACK        = 'setback_event';
    public static string $EVENT_INVEST_FUND    = 'invest_fund';

    public function __construct()
    {
        parent::__construct(
            "invest_progress",
            ["id", "created_at"],
            ["session_id", "event_type", "week_number", "balance_before", "balance_after"]
        );
    }

    /**
     * Bootstrap para registrar um evento
     */
    public function bootstrap(
        int $session_id,
        string $event_type,
        string $description,
        int $week_number,
        float $balance_before,
        float $balance_after,
        float $amount_involved = 0.00,
        ?array $meta = null
    ): ?self {
        $this->session_id = $session_id;
        $this->event_type = $event_type;
        $this->description = $description;
        $this->week_number = $week_number;
        $this->balance_before = $balance_before;
        $this->balance_after = $balance_after;
        $this->amount_involved = $amount_involved;
        
        if ($meta) {
            $this->meta = json_encode($meta);
        }

        return $this;
    }

    /**
     * Busca histórico recente da sessão
     */
    public function getHistory(int $session_id, int $limit = 20): array
    {
        return $this->find("session_id = :sid", "sid={$session_id}")
                    ->order("created_at DESC")
                    ->limit($limit)
                    ->fetch(true) ?? [];
    }
}