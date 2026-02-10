<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameFundConfig
 * Configuração dos Fundos de Investimento (Banco)
 *
 * Tabela: invest_funds_config
 */
class ModelGameFundConfig extends Model
{
    public function __construct()
    {
        parent::__construct(
            "invest_funds_config",
            [], // Nada protegido, apenas leitura para o game
            ["slug", "name", "min_yield_percent", "max_yield_percent"]
        );
    }

    /**
     * Retorna todos os fundos ativos para montar a tela de investimento
     */
    public function getAllFunds(): array
    {
        return $this->find()->order("id ASC")->fetch(true) ?? [];
    }

    /**
     * Busca configuração de um fundo pelo slug (ex: 'renda_variavel')
     */
    public function findBySlug(string $slug): ?self
    {
        return $this->find("slug = :s", "s={$slug}")->fetch();
    }

    /**
     * Calcula o rendimento da semana para este fundo
     * Se min != max, sorteia um valor aleatório entre eles
     */
    public function calculateYield(): float
    {
        $min = (float) $this->min_yield_percent;
        $max = (float) $this->max_yield_percent;

        if ($min === $max) {
            return $min;
        }

        // Lógica para sortear float (ex: entre -0.50 e 3.00)
        // Multiplica por 100 para trabalhar com inteiros no rand
        $rand = rand($min * 100, $max * 100);
        return $rand / 100;
    }
}