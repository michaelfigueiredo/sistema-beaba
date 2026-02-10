<?php

namespace Source\Models\System\Game;

use Source\Core\Connect;
use Source\Core\Model;

/**
 * Class ModelGameEventConfig
 * Cartas de Sorte e Revés
 *
 * Tabela: invest_events_config
 */
class ModelGameEventConfig extends Model
{
    public static string $TYPE_LUCK = 'luck';
    public static string $TYPE_SETBACK = 'setback';

    public function __construct()
    {
        parent::__construct(
            "invest_events_config",
            [],
            ["type", "description", "amount_min", "amount_max"]
        );
    }

    /**
     * Sorteia um evento aleatório do banco baseado no tipo
     * Usa ORDER BY RAND() do MySQL
     */
    public function getRandomEvent(string $type): ?self
    {
        // Nota: O método find() padrão do Model base pode não suportar ORDER BY RAND()
        // dependendo da implementação do seu Core.
        // Se o seu Core suportar custom query string no order(), use:
        // return $this->find("type = :t", "t={$type}")->order("RAND()")->fetch();

        // Caso contrário, implementação manual segura:
        try {
            $query = "SELECT * FROM {$this->entity} WHERE type = :type ORDER BY RAND() LIMIT 1";
            $stmt = Connect::getInstance()->prepare($query);
            $stmt->bindValue(":type", $type, \PDO::PARAM_STR);
            $stmt->execute();
            
            if (!$stmt->rowCount()) {
                return null;
            }

            return $stmt->fetchObject(static::class);
        } catch (\PDOException $e) {
            $this->fail = $e;
            return null;
        }
    }

    /**
     * Calcula o valor financeiro do evento
     */
    public function calculateAmount(): float
    {
        $min = (float) $this->amount_min;
        $max = (float) $this->amount_max;

        if ($min === $max) {
            return $min;
        }

        return (float) rand($min, $max);
    }
}