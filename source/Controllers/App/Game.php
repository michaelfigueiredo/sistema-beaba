<?php

declare(strict_types=1);

namespace Source\Controllers\App;

use Source\Controllers\App\App;
use Source\Models\System\Game\ModelGameSession;
use Source\Models\System\Game\ModelGameAsset;
use Source\Models\System\Game\ModelGameProgress;
use Source\Models\System\Game\ModelGameBoard;
use Source\Models\System\Game\ModelGameFundConfig;
use Source\Models\System\Game\ModelGameEventConfig;
use Source\Models\System\Game\ModelGameSettings;
use Source\Models\System\Wallet\ModelWallet;

/**
 * Class Game
 * Controlador Principal do Beabá Invest
 */
class Game extends App
{
    public function __construct()
    {
        parent::__construct(CONF_VIEW_APP);
    }

    /**
     * ==================================================================================
     * RENDERIZAÇÃO DA VIEW (GET /app/game)
     * ==================================================================================
     */
    public function invest(array $data): void
    {

        // 1. Busca/Cria Carteira Real (Wallet)
        $walletModel = new ModelWallet();
        $wallet = $walletModel->findByStudent($this->student->id);
        
        if (!$wallet) {
            $wallet = $walletModel->bootstrap($this->student->id, 0.00);
            $wallet->save();
        }

        // 2. Busca/Cria Sessão do Jogo
        $sessionModel = new ModelGameSession();
        $session = $sessionModel->findActiveByStudent($this->student->id);
        
        if (!$session) {
            $session = $sessionModel->bootstrap($this->student->id, (float)$wallet->balance_ds);
        } else {
            // FORCE SYNC: Atualiza saldo do jogo com a carteira real
            if ((float)$session->balance_ds !== (float)$wallet->balance_ds) {
                $session->balance_ds = $wallet->balance_ds;
            }
        }

        // === RESET LÓGICO AO RECARREGAR A PÁGINA ===
        // Limpa o mapa salvo para gerar um novo tabuleiro aleatório
        $state = $session->getState();
        unset($state['board_map']); 
        $session->setState($state);
        
        // Reseta posição para o início (0)
        $session->current_position = 0;
        $session->save();

        // 3. Gera Novo Tabuleiro (Sorteia 20 casas do pool de 100)
        $boardConfig = $this->getSessionBoard($session);

        // 4. Prepara o Estado Inicial (Injeção no JS)
        $assets = (new ModelGameAsset())->findBySession($session->id);
        $ownedAssets = [];
        foreach ($assets as $asset) {
            $ownedAssets[$asset->board_position_id] = true;
        }

        // 4. Prepara o Estado Inicial
        $assets = (new ModelGameAsset())->findBySession($session->id);
        $boardModel = new ModelGameBoard(); // Necessário para buscar ícones

        $ownedAssets = [];
        $portfolio = []; // NOVA LISTA COMPLETA

        foreach ($assets as $asset) {
            $ownedAssets[$asset->board_position_id] = true;
            
            // Busca o ícone original da casa (pois não salvamos o ícone no invest_assets)
            $originalTile = $boardModel->getPosition($asset->board_position_id);
            $icon = $originalTile ? $originalTile->icon : '💼';
            
            $portfolio[] = [
                'id' => $asset->board_position_id,
                'name' => $asset->asset_name,
                'icon' => $icon,
                'price' => (float)$asset->purchase_price,
                'rendimento' => (float)$asset->weekly_income,
                'yield_pct' => (float)$asset->weekly_yield_percent
            ];
        }

        $initialState = [
            "saldo" => (float)$session->balance_ds,
            "posicao" => (int)$session->current_position,
            "semana" => (int)$session->current_week,
            "rendimentosPendentes" => (float)$session->pending_income,
            "owned_assets" => $ownedAssets,
            "portfolio" => $portfolio, // <--- ADICIONADO AQUI
            "investimentos" => [
                "total" => (float)$session->investment_total,
                "alocacao" => [
                    "rendaFixa" => (float)$session->investment_renda_fixa,
                    "multimercado" => (float)$session->investment_multimercado,
                    "rendaVariavel" => (float)$session->investment_renda_variavel,
                    "cambial" => (float)$session->investment_cambial
                ]
            ]
        ];

        // 5. Renderiza View
        $params = [
            "head" => $this->seo->render(
                CONF_SITE_NAME . " - Beabá Invest",
                CONF_SITE_DESC,
                url(),
                theme("/assets/images/share.jpg", CONF_VIEW_APP),
            ),
            "user" => $this->user,
            "student" => $this->student,
            "board_config" => json_encode($boardConfig),
            "initial_state" => json_encode($initialState),
            "page" => "Game",
            "app" => "Game/client"
        ];

        echo $this->view->render("game", $params);
    }

    /**
     * ==================================================================================
     * ENDPOINTS DA API (AJAX)
     * ==================================================================================
     */

    /**
     * API: Retorna o estado atual
     */
    public function apiState(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        // Sync com Wallet
        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        if ($wallet && (float)$session->balance_ds !== (float)$wallet->balance_ds) {
            $session->balance_ds = $wallet->balance_ds;
            $session->save();
        }

        $assets = (new ModelGameAsset())->findBySession($session->id);
        $boardModel = new ModelGameBoard();
        $funds = (new ModelGameFundConfig())->getAllFunds();

        $ownedAssets = [];
        $portfolio = []; // NOVA LISTA
        $weeklyIncome = 0;

        foreach ($assets as $asset) {
            $ownedAssets[$asset->board_position_id] = true;
            $weeklyIncome += (float)$asset->weekly_income;
            
            // Busca ícone
            $originalTile = $boardModel->getPosition($asset->board_position_id);
            $icon = $originalTile ? $originalTile->icon : '💼';

            $portfolio[] = [
                'id' => $asset->board_position_id,
                'name' => $asset->asset_name,
                'icon' => $icon,
                'price' => (float)$asset->purchase_price,
                'rendimento' => (float)$asset->weekly_income,
                'yield_pct' => (float)$asset->weekly_yield_percent
            ];
        }

        $this->json([
            "success" => true,
            "saldo" => (float)$session->balance_ds,
            "posicao" => (int)$session->current_position,
            "semana" => (int)$session->current_week,
            "rendimentosPendentes" => (float)$session->pending_income,
            "rendimentoSemanalTotal" => (float)$weeklyIncome,
            "owned_assets" => $ownedAssets,
            "portfolio" => $portfolio, // <--- ENVIAR PARA O FRONT
            "investimentos" => [
                // ... (mesmo código anterior) ...
            ],
            "funds_config" => array_map(function($f) { return $f->data(); }, $funds)
        ]);
    }

    /**
     * API: Jogar Dados
     */
    public function apiRoll(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        if (!$wallet) {
            $this->json(["error" => "Carteira não encontrada."]);
            return;
        }

        $cost = ModelGameSettings::getDiceCost();

        // Valida saldo na Carteira Real
        if ((float)$wallet->balance_ds < $cost) {
            $this->json(["error" => "Saldo insuficiente na Carteira (Custo: D$ {$cost})"]);
            return;
        }

        // Debita
        if (!$wallet->debit($cost)) {
            $this->json(["error" => "Erro ao processar débito."]);
            return;
        }

        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;

        $d1 = rand(1, 6);
        $d2 = rand(1, 6);
        $total = $d1 + $d2;

        // Recupera o tabuleiro ATUAL (limitado a 20 casas)
        $board = $this->getSessionBoard($session);
        $totalCasas = count($board); // Deve ser 20
        
        $oldPos = $session->current_position;
        // Loop seguro
        $newPos = ($oldPos + $total) % $totalCasas;
        
        $session->current_position = $newPos;
        $session->touchLastPlayed();
        $session->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_DICE_ROLL,
            "Rolou dados: {$d1} + {$d2} = {$total}",
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            (float)$cost,
            ["dice1" => $d1, "dice2" => $d2, "move" => $total]
        )->save();

        // Processa Eventos Imediatos
        $currentTile = $board[$newPos]; 
        $eventResult = null;

        if ($currentTile) {
            if ($currentTile->type === 'sorte') {
                $event = (new ModelGameEventConfig())->getRandomEvent('luck');
                if ($event) {
                    $val = (float)$event->calculateAmount();
                    $wallet->credit($val);
                    $session->balance_ds = $wallet->balance_ds;
                    $session->save();
                    
                    $eventResult = ["type" => "luck", "text" => $event->description, "value" => $val];
                    
                    (new ModelGameProgress())->bootstrap(
                        $session->id, ModelGameProgress::$EVENT_LUCK, $event->description, $session->current_week,
                        (float)$session->balance_ds - $val, (float)$session->balance_ds, $val
                    )->save();
                }
            } elseif ($currentTile->type === 'reves') {
                $event = (new ModelGameEventConfig())->getRandomEvent('setback');
                if ($event) {
                    $val = (float)$event->calculateAmount();
                    if (!$wallet->debit($val)) {
                        // Se não tiver saldo, zera
                        $val = (float)$wallet->balance_ds;
                        $wallet->debit($val);
                    }
                    $session->balance_ds = $wallet->balance_ds;
                    $session->save();
                    
                    $eventResult = ["type" => "reves", "text" => $event->description, "value" => -$val];

                    (new ModelGameProgress())->bootstrap(
                        $session->id, ModelGameProgress::$EVENT_SETBACK, $event->description, $session->current_week,
                        (float)$session->balance_ds + $val, (float)$session->balance_ds, $val
                    )->save();
                }
            }
        }

        $this->json([
            "success" => true,
            "dice1" => $d1,
            "dice2" => $d2,
            "total" => $total,
            "new_position" => $newPos,
            "new_balance" => (float)$session->balance_ds,
            "tile" => $currentTile,
            "event" => $eventResult
        ]);
    }

    /**
     * API: Comprar Ativo
     */
    public function apiBuy(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        $board = $this->getSessionBoard($session);
        
        $visualPos = $session->current_position;
        if (!isset($board[$visualPos])) {
            $this->json(["error" => "Posição inválida."]);
            return;
        }

        $tile = $board[$visualPos];

        if ($tile->type !== 'ativo') {
            $this->json(["error" => "Esta casa não é um ativo comprável."]);
            return;
        }

        // Verifica posse usando o ID original (position do banco)
        $owned = (new ModelGameAsset())->find("session_id = :s AND board_position_id = :p", 
            "s={$session->id}&p={$tile->position}")->count();
        
        if ($owned > 0) {
            $this->json(["error" => "Você já possui este ativo."]);
            return;
        }

        if (!$wallet->debit((float)$tile->purchase_price)) {
            $this->json(["error" => "Saldo insuficiente na Carteira."]);
            return;
        }

        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;
        $session->save();

        (new ModelGameAsset())->bootstrap(
            $session->id,
            (int)$tile->position, // ID original
            $tile->name,
            (float)$tile->purchase_price,
            (float)$tile->weekly_yield_percent,
            $session->current_week
        )->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_BUY_ASSET,
            "Comprou {$tile->name}",
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            (float)$tile->purchase_price
        )->save();

        $this->json([
            "success" => true,
            "message" => "Ativo comprado com sucesso!",
            "balance" => (float)$session->balance_ds
        ]);
    }

    /**
     * API: Vender Ativo
     */
    public function apiSell(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        if (!$wallet) {
            $this->json(["error" => "Carteira não encontrada"]);
            return;
        }

        $assetId = (int)filter_input(INPUT_POST, 'asset_id', FILTER_SANITIZE_NUMBER_INT);

        if ($assetId <= 0) {
            $this->json(["error" => "ID do ativo inválido"]);
            return;
        }

        // Busca o ativo
        $asset = (new ModelGameAsset())->find("id = :id AND session_id = :sid",
            "id={$assetId}&sid={$session->id}")->fetch();

        if (!$asset) {
            $this->json(["error" => "Ativo não encontrado ou não pertence a você"]);
            return;
        }

        // Valor de venda (usa o purchase_price)
        $salePrice = (float)$asset->purchase_price;

        // Credita na carteira
        if (!$wallet->credit($salePrice)) {
            $this->json(["error" => "Erro ao processar crédito na carteira"]);
            return;
        }

        // Atualiza sessão
        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;
        $session->save();

        // Deleta o ativo
        $asset->destroy();

        // Registra evento
        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_SELL_ASSET,
            "Vendeu {$asset->asset_name}",
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            $salePrice
        )->save();

        // Busca ativos atualizados
        $assets = (new ModelGameAsset())->findBySession($session->id);
        $portfolio = [];

        foreach ($assets as $asset) {
            $portfolio[] = [
                'id' => $asset->id,
                'name' => $asset->asset_name,
                'price' => (float)$asset->purchase_price,
                'rendimento' => (float)$asset->weekly_income,
                'yield_pct' => (float)$asset->weekly_yield_percent
            ];
        }

        $this->json([
            "success" => true,
            "message" => "Ativo vendido com sucesso!",
            "new_balance" => (float)$session->balance_ds,
            "portfolio" => $portfolio
        ]);
    }

    /**
     * API: Regenerar Tabuleiro
     */
    public function apiResetBoard(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        // Gera novo tabuleiro (sorteia 20 casas do pool de 100)
        $newBoard = $this->getSessionBoard($session);

        if (!$newBoard || empty($newBoard)) {
            $this->json(["error" => "Erro ao gerar novo tabuleiro"]);
            return;
        }

        // Registra evento de reset
        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_WEEK_ADVANCE, // Usando como base
            "Regenerou o tabuleiro",
            $session->current_week,
            (float)$session->balance_ds,
            (float)$session->balance_ds,
            0
        )->save();

        $this->json([
            "success" => true,
            "message" => "Tabuleiro regenerado com sucesso!",
            "new_board" => $newBoard
        ]);
    }

    /**
     * API: Coletar Rendimentos
     */
    public function apiCollect(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);

        if ($session->pending_income <= 0) {
            $this->json(["error" => "Nada a coletar."]);
            return;
        }

        $amount = (float)$session->pending_income;
        
        if (!$wallet->credit($amount)) {
            $this->json(["error" => "Erro ao processar crédito na carteira."]);
            return;
        }

        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;
        $session->total_earned += $amount;
        $session->pending_income = 0;
        $session->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_COLLECT_INCOME,
            "Coletou D$ " . number_format($amount, 2),
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            $amount
        )->save();

        $this->json([
            "success" => true,
            "collected" => $amount,
            "new_balance" => (float)$session->balance_ds
        ]);
    }

    /**
     * API: Avançar Semana
     */
    public function apiNextWeek(): void
    {
        $session = $this->getSession();
        if (!$session) return;
        
        $session->current_week++;

        // Ativos
        $assets = (new ModelGameAsset())->findBySession($session->id);
        $assetIncome = 0;
        foreach ($assets as $asset) {
            $assetIncome += (float)$asset->weekly_income;
        }

        // Fundos
        $fundsConfig = (new ModelGameFundConfig())->getAllFunds();
        $fundIncome = 0;
        
        $map = [
            'renda_fixa' => 'investment_renda_fixa',
            'multimercado' => 'investment_multimercado',
            'renda_variavel' => 'investment_renda_variavel',
            'cambial' => 'investment_cambial'
        ];

        foreach ($fundsConfig as $fund) {
            $col = $map[$fund->slug] ?? null;
            if ($col && $session->$col > 0) {
                $yield = $fund->calculateYield(); 
                $gain = $session->$col * ($yield / 100);
                $fundIncome += $gain;
            }
        }

        $totalIncome = $assetIncome + $fundIncome;
        $session->pending_income += $totalIncome;
        $session->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_WEEK_ADVANCE,
            "Semana {$session->current_week}. Rendimentos: D$ " . number_format($totalIncome, 2),
            $session->current_week,
            (float)$session->balance_ds,
            (float)$session->balance_ds,
            0,
            ["asset_income" => $assetIncome, "fund_income" => $fundIncome]
        )->save();

        $this->json([
            "success" => true,
            "week" => $session->current_week,
            "new_income" => $totalIncome,
            "total_pending" => (float)$session->pending_income
        ]);
    }

    /**
     * API: Investir em Fundos
     */
    public function apiInvest(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);

        $amount = (float)filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $allocation = $_POST['allocation'] ?? [];

        if ($amount <= 0) {
            $this->json(["error" => "Valor inválido."]);
            return;
        }

        $totalPct = array_sum($allocation);
        if ($totalPct != 100) {
            $this->json(["error" => "Alocação deve somar 100%."]);
            return;
        }

        if (!$wallet->debit($amount)) {
            $this->json(["error" => "Saldo insuficiente na Carteira."]);
            return;
        }

        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;
        $session->investment_total += $amount;

        $keys = [
            'rendaFixa' => 'investment_renda_fixa',
            'multimercado' => 'investment_multimercado',
            'rendaVariavel' => 'investment_renda_variavel',
            'cambial' => 'investment_cambial'
        ];

        foreach ($allocation as $key => $pct) {
            if (isset($keys[$key])) {
                $col = $keys[$key];
                $val = $amount * ($pct / 100);
                $session->$col += $val;
            }
        }
        
        $session->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            ModelGameProgress::$EVENT_INVEST_FUND,
            "Investiu D$ {$amount}",
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            $amount,
            ["allocation" => $allocation]
        )->save();

        $this->json([
            "success" => true, 
            "balance" => (float)$session->balance_ds, 
            "invested" => (float)$session->investment_total
        ]);
    }

    /**
     * API: Resgatar de Fundos
     */
    public function apiWithdraw(): void
    {
        $session = $this->getSession();
        if (!$session) return;

        $wallet = (new ModelWallet())->findByStudent($session->student_id);

        $amount = (float)filter_input(INPUT_POST, 'amount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        
        if ($amount <= 0 || $amount > $session->investment_total) {
            $this->json(["error" => "Valor inválido ou insuficiente nos investimentos."]);
            return;
        }

        if (!$wallet->credit($amount)) {
            $this->json(["error" => "Erro ao processar crédito na carteira."]);
            return;
        }

        $oldBalance = (float)$session->balance_ds;
        $session->balance_ds = $wallet->balance_ds;
        
        $ratio = $amount / $session->investment_total;
        if ($session->investment_total == 0) $ratio = 0;
        
        $session->investment_total -= $amount;

        $cols = ['investment_renda_fixa', 'investment_multimercado', 'investment_renda_variavel', 'investment_cambial'];
        foreach ($cols as $col) {
            $deduct = $session->$col * $ratio;
            $session->$col -= $deduct;
            if ($session->$col < 0) $session->$col = 0;
        }

        $session->save();

        (new ModelGameProgress())->bootstrap(
            $session->id,
            "fund_withdraw",
            "Resgatou D$ {$amount}",
            $session->current_week,
            $oldBalance,
            (float)$session->balance_ds,
            $amount
        )->save();

        $this->json([
            "success" => true, 
            "balance" => (float)$session->balance_ds, 
            "invested" => (float)$session->investment_total
        ]);
    }

    /**
     * API: Histórico
     */
    public function apiHistory(): void
    {
        $session = $this->getSession();
        if (!$session) return;
        
        $history = (new ModelGameProgress())->getHistory($session->id, 50);
        
        $data = array_map(function($h) {
            return [
                "acao" => $h->description,
                "hora" => date("H:i", strtotime($h->created_at)),
                "week" => $h->week_number
            ];
        }, $history);

        $this->json(["success" => true, "history" => $data]);
    }

    /**
     * ==================================================================================
     * MÉTODOS AUXILIARES
     * ==================================================================================
     */

    /**
     * Gera ou Recupera o Tabuleiro da Sessão
     * Se não existir ou for resetado, gera um novo de 20 casas.
     */
    private function getSessionBoard(ModelGameSession $session): array
    {
        $state = $session->getState();
        $savedMap = $state['board_map'] ?? null;
        
        $boardModel = new ModelGameBoard();
        $allTiles = $boardModel->getBoardApi(); // Pega todas as 100 casas do banco

        // 1. Tenta recuperar ordem salva (Se existir e tiver casas)
        if ($savedMap && is_array($savedMap) && count($savedMap) > 0) {
            $orderedBoard = [];
            $tilesById = [];
            foreach ($allTiles as $tile) {
                $tilesById[$tile->position] = $tile;
            }
            // Reconstrói baseado no ID salvo
            foreach ($savedMap as $originalId) {
                if (isset($tilesById[$originalId])) {
                    $orderedBoard[] = $tilesById[$originalId];
                }
            }
            return $orderedBoard;
        }

        // 2. Se não tem mapa salvo (Novo Jogo/Reset), cria seleção de 20
        $startTile = null;
        $pool = [];

        foreach ($allTiles as $tile) {
            // Garante que o Início esteja presente e seja o primeiro
            if ($tile->type === 'inicio' || (int)$tile->position === 0) {
                $startTile = $tile;
            } else {
                $pool[] = $tile;
            }
        }

        // Embaralha o resto das casas
        shuffle($pool);

        // Seleciona apenas 19 itens para formar 20 com o Início
        $selectedTiles = array_slice($pool, 0, 19);

        $finalBoard = [];
        if ($startTile) {
            $finalBoard[] = $startTile;
        }
        $finalBoard = array_merge($finalBoard, $selectedTiles);

        // Salva os IDs escolhidos para persistência nas chamadas AJAX
        $mapIds = array_map(function($t) { return $t->position; }, $finalBoard);
        
        $state['board_map'] = $mapIds;
        $session->setState($state);
        $session->save();

        return $finalBoard;
    }

    private function getSession(): ?ModelGameSession
    {
        $this->student = studentUser();
        if (!$this->student) {
            $this->json(["error" => "Sessão expirada. Recarregue a página."]);
            return null;
        }
        $session = (new ModelGameSession())->findActiveByStudent($this->student->id);
        if (!$session) {
            $this->json(["error" => "Erro no jogo. Recarregue a página."]);
            return null;
        }
        return $session;
    }

    private function json(array $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}