<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameSettings
 * Configurações globais do jogo
 *
 * Tabela: invest_settings
 */
class ModelGameSettings extends Model
{
    public function __construct()
    {
        parent::__construct(
            "invest_settings",
            [],
            ["setting_key", "setting_value"]
        );
    }

    /**
     * Busca o valor de uma configuração
     */
    public static function getValue(string $key, string $default = null): string
    {
        $instance = new self();
        $result = $instance->find("setting_key = :key", "key={$key}")->fetch();
        
        return $result ? $result->setting_value : ($default ?? "");
    }

    /**
     * Helper para buscar o saldo inicial
     */
    public static function getInitialBalance(): float
    {
        return (float) self::getValue('initial_balance', '500.00');
    }

    /**
     * Helper para buscar custo do dado
     */
    public static function getDiceCost(): float
    {
        return (float) self::getValue('dice_cost', '5.00');
    }
}