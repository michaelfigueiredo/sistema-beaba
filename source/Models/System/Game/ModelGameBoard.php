<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameBoard
 * Configuração do tabuleiro (Read-Only para o jogador)
 *
 * Tabela: invest_board_config
 */
class ModelGameBoard extends Model
{
    public function __construct()
    {
        parent::__construct(
            "invest_board_config",
            [], // Nada protegido, tabela de config
            ["position", "type", "name"]
        );
    }

    /**
     * Retorna o tabuleiro completo ordenado
     */
    public function getBoard(): array
    {
        return $this->find()->order("position ASC")->fetch(true) ?? [];
    }

    /**
     * Busca detalhes de uma casa específica
     */
    public function getPosition(int $position): ?self
    {
        return $this->find("position = :pos", "pos={$position}")->fetch();
    }
    
    /**
     * Retorna o tabuleiro formatado para API/Frontend
     */
    public function getBoardApi(): array
    {
        $board = $this->getBoard();
        $response = [];
        
        if ($board) {
            foreach ($board as $house) {
                $response[] = $house->data();
            }
        }
        
        return $response;
    }
}