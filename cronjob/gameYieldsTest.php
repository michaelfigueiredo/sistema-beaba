<?php

/**
 * CRONJOB DE RENDIMENTOS DIÁRIOS (COM AUTO-CORREÇÃO)
 * 
 * Localização: /cronjob/cron_daily_yield.php
 * Uso via Browser: seudominio.com/cronjob/cron_daily_yield.php?key=123456&force=true
 */

// 1. CONFIGURAÇÃO
define('CRON_KEY', '123456'); // Senha de segurança
$key = filter_input(INPUT_GET, 'key', FILTER_SANITIZE_SPECIAL_CHARS);
$force = filter_input(INPUT_GET, 'force', FILTER_VALIDATE_BOOLEAN); // ?force=true para rodar mesmo se já rodou hoje

if ($key !== CRON_KEY) die("⛔ Acesso Negado.");

// Configuração de ambiente
set_time_limit(0);
ini_set('memory_limit', '512M');
ignore_user_abort(true);
ob_implicit_flush(true);
while (ob_get_level()) ob_end_clean();

// Carregamento do Framework
if (file_exists(__DIR__ . "/../vendor/autoload.php")) {
    require __DIR__ . "/../vendor/autoload.php";
} else {
    require __DIR__ . "/vendor/autoload.php";
}

use Source\Models\System\Game\ModelGameSession;
use Source\Models\System\Game\ModelGameAsset;
use Source\Models\System\Game\ModelGameProgress;
use Source\Models\System\Game\ModelGameFundConfig;

// Estilo visual para teste no navegador
echo "<style>body{background:#1e1e1e; color:#eee; font-family:monospace; padding:20px;} .ok{color:#4caf50;} .warn{color:#ff9800;} .err{color:#f44336;} .box{background:#2d2d2d; padding:15px; margin-bottom:10px; border-radius:5px; border-left:4px solid #2196f3;}</style>";
echo "<h1>🚀 EXECUÇÃO DE RENDIMENTOS DIÁRIOS</h1>";

try {
    // --- PASSO 1: CALCULAR TAXAS DO MERCADO ---
    echo "<p>📊 <strong>Calculando taxas do dia...</strong></p>";
    
    $fundModel = new ModelGameFundConfig();
    $funds = $fundModel->getAllFunds();
    $dailyRates = [];

    // Se a tabela estiver vazia, usa valores padrão
    if (empty($funds)) {
        $dailyRates = [
            'renda_fixa' => 0.80,
            'multimercado' => 1.20,
            'renda_variavel' => 1.50, // média
            'cambial' => 2.10
        ];
        echo "<span class='warn'>⚠️ Tabela de configuração vazia. Usando taxas padrão.</span><br>";
    } else {
        foreach ($funds as $fund) {
            $rate = $fund->calculateYield(); 
            $dailyRates[$fund->slug] = $rate;
            echo "Fund: {$fund->name} ({$fund->slug}) -> <span class='ok'>{$rate}%</span><br>";
        }
    }
    echo "<hr>";

    // --- PASSO 2: PROCESSAR ALUNOS ---
    $sessionModel = new ModelGameSession();
    $sessions = $sessionModel->find("is_active = 1")->fetch(true);
    
    if (!$sessions) {
        die("<p class='err'>Nenhum jogador ativo.</p>");
    }

    $count = 0;
    
    // Mapeamento DB -> Slug
    $fundMap = [
        'renda_fixa' => 'investment_renda_fixa',
        'multimercado' => 'investment_multimercado',
        'renda_variavel' => 'investment_renda_variavel',
        'cambial' => 'investment_cambial'
    ];

    foreach ($sessions as $session) {
        $count++;
        echo "<div class='box'>";
        echo "<strong>👤 Aluno ID: {$session->student_id}</strong> | Semana Atual: {$session->current_week}<br>";
        
        // --- AUTO-CORREÇÃO DE "DINHEIRO FANTASMA" ---
        // Verifica se o total investido bate com a soma dos fundos
        $realAllocated = (float)$session->investment_renda_fixa + 
                         (float)$session->investment_multimercado + 
                         (float)$session->investment_renda_variavel + 
                         (float)$session->investment_cambial;
        
        $totalDeclared = (float)$session->investment_total;
        $ghostMoney = $totalDeclared - $realAllocated;

        // Se houver discrepância maior que 1 centavo
        if ($ghostMoney > 0.01) {
            echo "<span class='warn'>🛠️ Correção: Encontrado D$ " . number_format($ghostMoney, 2) . " não alocado. Movendo para Renda Fixa.</span><br>";
            // Move para Renda Fixa (Investimento padrão)
            $session->investment_renda_fixa += $ghostMoney;
            // Opcional: Salvar agora ou deixar salvar no final
        }

        // --- CÁLCULO DE RENDIMENTOS DE FUNDOS ---
        $fundIncome = 0;
        echo "<small>Detalhamento de Investimentos:</small><br>";
        
        foreach ($dailyRates as $slug => $rate) {
            $dbColumn = $fundMap[$slug] ?? null;
            if ($dbColumn) {
                $invested = (float)$session->$dbColumn;
                if ($invested > 0) {
                    $gain = $invested * ($rate / 100);
                    $fundIncome += $gain;
                    echo "&nbsp; • $slug: D$ " . number_format($invested, 2) . " x {$rate}% = <span class='ok'>+D$ " . number_format($gain, 2) . "</span><br>";
                }
            }
        }

        // --- CÁLCULO DE ATIVOS DO TABULEIRO ---
        $assets = (new ModelGameAsset())->find("session_id = :sid", "sid={$session->id}")->fetch(true);
        $assetIncome = 0;
        if ($assets) {
            foreach ($assets as $asset) {
                $assetIncome += (float)$asset->weekly_income;
            }
        }
        if ($assetIncome > 0) {
            echo "🏠 Ativos do Tabuleiro: <span class='ok'>+D$ " . number_format($assetIncome, 2) . "</span><br>";
        }

        // --- TOTAL E SALVAMENTO ---
        $totalDailyIncome = $fundIncome + $assetIncome;
        
        if ($totalDailyIncome > 0) {
            // Avança semana e credita no PENDENTE
            $session->current_week++;
            $session->pending_income = (float)$session->pending_income + $totalDailyIncome;
            $session->save();

            echo "<strong>💰 TOTAL GERADO HOJE: D$ " . number_format($totalDailyIncome, 2) . "</strong><br>";
            echo "Novo saldo pendente (A Receber): D$ " . number_format($session->pending_income, 2);
            
            // Log de Auditoria
            (new ModelGameProgress())->bootstrap(
                $session->id,
                ModelGameProgress::$EVENT_WEEK_ADVANCE,
                "Rendimento Diário (Semanas {$session->current_week}). Gerado: D$ " . number_format($totalDailyIncome, 2),
                $session->current_week,
                (float)$session->balance_ds,
                (float)$session->balance_ds,
                0,
                ["source" => "cron_daily", "breakdown" => ["fund" => $fundIncome, "asset" => $assetIncome]]
            )->save();

        } else {
            echo "<span class='warn'>Sem rendimentos gerados hoje (Saldo investido zerado ou taxas nulas).</span>";
        }
        
        echo "</div>";
        flush();
    }

    echo "<h2>✅ Processamento Concluído! {$count} jogadores verificados.</h2>";

} catch (Exception $e) {
    echo "<h1 class='err'>❌ ERRO CRÍTICO</h1>";
    echo $e->getMessage();
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}