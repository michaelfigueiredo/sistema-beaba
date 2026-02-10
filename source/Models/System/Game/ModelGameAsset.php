<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameAsset
 * Itens comprados pelo jogador (Inventário)
 *
 * Tabela: invest_assets
 */
class ModelGameAsset extends Model
{
    public function __construct()
    {
        parent::__construct(
            "invest_assets",
            ["id", "created_at"],
            ["session_id", "asset_name", "purchase_price", "weekly_yield_percent"]
        );
    }

    /**
     * Bootstrap para criar um novo ativo comprado
     */
    public function bootstrap(
        int $session_id,
        int $board_position_id,
        string $asset_name,
        float $purchase_price,
        float $weekly_yield_percent,
        int $purchased_at_week
    ): ?self {
        $this->session_id = $session_id;
        $this->board_position_id = $board_position_id;
        $this->asset_name = $asset_name;
        $this->purchase_price = $purchase_price;
        $this->weekly_yield_percent = $weekly_yield_percent;
        $this->purchased_at_week = $purchased_at_week;

        // Calcula rendimento automaticamente
        $this->weekly_income = ($purchase_price * ($weekly_yield_percent / 100));

        return $this;
    }

    /**
     * Busca ativos por sessão
     */
    public function findBySession(int $session_id): array
    {
        return $this->find("session_id = :sid", "sid={$session_id}")->fetch(true) ?? [];
    }
}