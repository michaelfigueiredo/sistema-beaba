<?php

namespace Source\Models\System\Game;

use Source\Core\Model;

/**
 * Class ModelGameSession
 * Gerencia o estado (save game) do aluno no Beabá Invest
 *
 * Tabela: invest_sessions
 * PK: id
 */
class ModelGameSession extends Model
{
    /** @var array Cache dos ativos */
    private $assets = null;

    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "invest_sessions", 
            ["id", "created_at", "updated_at", "last_played_at"], // Protegidos
            ["student_id"] // Obrigatórios
        );
    }

    /**
     * Bootstrap para iniciar uma nova sessão
     */
    public function bootstrap(int $student_id, float $initial_balance = 500.00): ?self
    {
        $this->student_id = $student_id;
        $this->balance_ds = $initial_balance;
        $this->current_position = 0;
        $this->current_week = 1;
        $this->is_active = 1;
        
        // Zera contadores
        $this->investment_total = 0;
        $this->pending_income = 0;
        $this->total_earned = 0;

        return $this;
    }

    /**
     * Busca sessão ativa de um estudante
     */
    public function findActiveByStudent(int $student_id): ?self
    {
        return $this->find("student_id = :sid AND is_active = 1", "sid={$student_id}")->fetch();
    }

    /**
     * Retorna os ativos vinculados a esta sessão
     * @return array|null
     */
    public function getAssets(): ?array
    {
        if ($this->assets) {
            return $this->assets;
        }

        if (empty($this->id)) {
            return [];
        }

        $assetModel = new ModelGameAsset();
        $this->assets = $assetModel->find("session_id = :sid", "sid={$this->id}")->fetch(true);
        return $this->assets;
    }

    /**
     * Manipulador para o campo JSON game_state
     */
    public function getState(): array
    {
        if (empty($this->game_state)) {
            return [];
        }
        return json_decode($this->game_state, true) ?? [];
    }

    /**
     * Salva array no campo JSON
     */
    public function setState(array $state): void
    {
        $this->game_state = json_encode($state);
    }

    /**
     * Finaliza a sessão atual
     */
    public function endSession(): bool
    {
        $this->is_active = 0;
        return $this->save();
    }

    /**
     * Atualiza o timestamp de última jogada
     */
    public function touchLastPlayed(): bool
    {
        if (empty($this->id)) return false;
        
        return $this->update(
            ["last_played_at" => date("Y-m-d H:i:s")], 
            "id = :id", 
            "id={$this->id}"
        );
    }
}