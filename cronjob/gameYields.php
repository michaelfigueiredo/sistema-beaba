<?php

/**
 * CRONJOB: BEABÁ INVEST - ATUALIZAÇÃO DIÁRIA DE RENDIMENTOS
 * 
 * Execução recomendada: Diariamente (ex: 00:00)
 * Função: Avança uma "Semana" do jogo para todos os alunos ativos,
 * gerando rendimentos de ativos e fundos.
 */

// 1. Configuração de Ambiente
set_time_limit(0); // Remove limite de tempo de execução
ini_set('memory_limit', '512M'); // Garante memória suficiente para lotes
ignore_user_abort(true); // Continua rodando mesmo se a conexão cair (se rodado via http)

// Verifica se está rodando via CLI (Segurança)
if (php_sapi_name() !== 'cli') {
    die("Acesso negado. Este script deve ser executado via linha de comando.");
}

require __DIR__ . "/../vendor/autoload.php";

use Source\Core\Connect;
use Source\Models\System\Game\ModelGameSession;
use Source\Models\System\Game\ModelGameAsset;
use Source\Models\System\Game\ModelGameProgress;
use Source\Models\System\Game\ModelGameFundConfig;
use Source\Models\System\Wallet\ModelWallet;

// Configuração do Lote
$batchSize = 50; // Processa 50 alunos por vez
$sleepTime = 1;  // Espera 1 segundo entre lotes (alivia CPU)

$start = microtime(true);
logMsg("=== INICIANDO CRON DE RENDIMENTOS ===");

try {
    // 2. Definição Global do Mercado (Para o dia de hoje)
    // Calculamos a oscilação dos fundos UMA VEZ para aplicar a todos igualmente
    logMsg("Calculando taxas do mercado para hoje...");
    
    $fundModel = new ModelGameFundConfig();
    $funds = $fundModel->getAllFunds();
    $dailyRates = [];

    foreach ($funds as $fund) {
        // Calcula o rendimento (fixo ou randômico baseados no config do banco)
        $rate = $fund->calculateYield(); 
        $dailyRates[$fund->slug] = $rate;
        logMsg("Fundo: {$fund->name} | Taxa do dia: {$rate}%");
    }

    // 3. Contagem de Sessões Ativas
    $sessionModel = new ModelGameSession();
    $totalSessions = $sessionModel->find("is_active = 1")->count();
    
    if ($totalSessions === 0) {
        logMsg("Nenhuma sessão ativa encontrada. Finalizando.");
        exit;
    }

    logMsg("Total de jogadores ativos: {$totalSessions}");
    
    // 4. Processamento em Lotes
    $processed = 0;
    $offset = 0;

    // Mapeamento Colunas DB -> Slugs
    $fundMap = [
        'renda_fixa' => 'investment_renda_fixa',
        'multimercado' => 'investment_multimercado',
        'renda_variavel' => 'investment_renda_variavel',
        'cambial' => 'investment_cambial'
    ];

    $today = date('Y-m-d');

    while ($processed < $totalSessions) {
        // Busca lote
        $sessions = $sessionModel->find("is_active = 1")
                                 ->limit($batchSize)
                                 ->offset($offset)
                                 ->fetch(true);

        if (!$sessions) break;

        /** @var ModelGameSession $session */
        foreach ($sessions as $session) {
            try {
                // A. NOVO: Sincronizar com Wallet antes de processar
                $wallet = (new ModelWallet())->findByStudent($session->student_id);
                if ($wallet && (float)$session->balance_ds !== (float)$wallet->balance_ds) {
                    logMsg("  [SYNC] Aluno {$session->student_id}: Wallet D$ {$wallet->balance_ds}");
                    $session->balance_ds = (float)$wallet->balance_ds;
                }

                // B. NOVO: Proteção contra dupla-execução
                $lastProcessedDate = date('Y-m-d', strtotime($session->updated_at ?? 'now'));
                if ($lastProcessedDate === $today) {
                    logMsg("  [SKIP] Sessão {$session->id} já processada hoje. Pulando...");
                    continue;
                }

                // C. Avança a semana
                $session->current_week++;

                // D. NOVO: Validar e Corrigir Dinheiro Fantasma
                $realAllocated = (float)$session->investment_renda_fixa +
                                 (float)$session->investment_multimercado +
                                 (float)$session->investment_renda_variavel +
                                 (float)$session->investment_cambial;

                $totalDeclared = (float)$session->investment_total;
                $ghostMoney = $totalDeclared - $realAllocated;

                if ($ghostMoney > 0.01) {
                    logMsg("  [GHOST] Aluno {$session->student_id}: D$ " . number_format($ghostMoney, 2) . " não alocado. Corrigindo...");
                    $session->investment_renda_fixa += $ghostMoney;
                    $session->investment_total = $realAllocated + $ghostMoney;
                }

                // E. Calcula Rendimento dos Ativos (Inventário)
                // Otimização: Somar direto via SQL seria mais rápido, mas via Model mantém a regra de negócio
                $assets = (new ModelGameAsset())->find("session_id = :sid", "sid={$session->id}")->fetch(true);
                $assetIncome = 0;

                if ($assets) {
                    foreach ($assets as $asset) {
                        $assetIncome += (float)$asset->weekly_income;
                    }
                }

                // F. Calcula Rendimento dos Fundos (Baseado nas taxas globais calculadas no início)
                $fundIncome = 0;
                foreach ($dailyRates as $slug => $rate) {
                    $dbColumn = $fundMap[$slug] ?? null;
                    
                    if ($dbColumn && !empty($session->$dbColumn) && $session->$dbColumn > 0) {
                        // Cálculo: Saldo Investido * (Porcentagem / 100)
                        $gain = (float)$session->$dbColumn * ($rate / 100);
                        $fundIncome += $gain;
                    }
                }

                // G. Atualiza Saldo Pendente (Regra: Pending Income acumula até o usuário coletar)
                $totalIncome = $assetIncome + $fundIncome;
                $session->pending_income = (float)$session->pending_income + $totalIncome;

                // Salva Sessão
                $session->save();

                // H. Registra Log de Progresso (Opcional: Pode comentar isso se tiver MILHARES de alunos para poupar espaço)
                // Se for manter, é bom para auditoria
                if ($totalIncome != 0) {
                    (new ModelGameProgress())->bootstrap(
                        $session->id,
                        ModelGameProgress::$EVENT_WEEK_ADVANCE, // "Virada de turno"
                        "Atualização Diária (Semana {$session->current_week}). Rendimentos: D$ " . number_format($totalIncome, 2),
                        $session->current_week,
                        (float)$session->balance_ds,
                        (float)$session->balance_ds,
                        0,
                        ["asset_income" => $assetIncome, "fund_income" => $fundIncome, "market_rates" => $dailyRates]
                    )->save();
                }

            } catch (Exception $eUser) {
                logMsg("Erro no usuário ID {$session->student_id}: " . $eUser->getMessage());
                // Continua para o próximo usuário
            }
        }

        // Atualiza contadores
        $processed += count($sessions);
        $offset += $batchSize;
        
        logMsg("Processados: {$processed}/{$totalSessions}...");

        // Limpeza de Memória e Pausa
        unset($sessions);
        gc_collect_cycles(); // Coleta lixo cíclico do PHP
        sleep($sleepTime);   // Descanso para o servidor
    }

    $end = microtime(true);
    $duration = number_format($end - $start, 2);
    logMsg("=== CRON FINALIZADO COM SUCESSO EM {$duration} SEGUNDOS ===");

} catch (Exception $e) {
    logMsg("ERRO CRÍTICO NO CRON: " . $e->getMessage());
}

/**
 * Helper para Log no Terminal/Arquivo
 * ✅ NOVO: Persiste logs em arquivo para auditoria
 */
function logMsg($msg) {
    $date = date("Y-m-d H:i:s");
    $logLine = "[{$date}] {$msg}" . PHP_EOL;

    // Saída no terminal
    echo $logLine;

    // ✅ NOVO: Log persistido em arquivo
    $logDir = __DIR__ . "/../storage/logs";
    $logFile = $logDir . "/cron_game_yields.log";

    // Criar diretório se não existir
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }

    // Escrever no arquivo (append mode)
    @file_put_contents($logFile, $logLine, FILE_APPEND);

    // ✅ NOVO: Rotacionar logs maiores que 10MB
    if (file_exists($logFile) && filesize($logFile) > 10485760) { // 10MB
        $archived = $logFile . "." . date("Y-m-d_H-i-s");
        @rename($logFile, $archived);
        echo "[{$date}] [ROTATE] Log rotacionado: {$archived}" . PHP_EOL;
    }
}