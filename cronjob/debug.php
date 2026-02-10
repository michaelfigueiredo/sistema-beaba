<?php

/**
 * FORÇAR RENDIMENTO MANUALMENTE
 * Local: /cronjob/force_yield.php?key=123456
 */

define('CRON_KEY', '123456');
$key = filter_input(INPUT_GET, 'key', FILTER_SANITIZE_SPECIAL_CHARS);
if ($key !== CRON_KEY) die("⛔ Acesso Negado.");

if (file_exists(__DIR__ . "/../vendor/autoload.php")) {
    require __DIR__ . "/../vendor/autoload.php";
} else {
    require __DIR__ . "/vendor/autoload.php";
}

use Source\Models\System\Game\ModelGameSession;
use Source\Core\Connect;

// Estilo
echo "<style>body{background:#222; color:#fff; font-family:monospace; padding:20px; font-size:16px;} .ok{color:#0f0;} .err{color:#f44336;}</style>";
echo "<h1>💪 Script de Força Bruta</h1>";

// 1. Busca usuários ativos via PDO puro para garantir que não é cache de Model
$stmt = Connect::getInstance()->query("SELECT * FROM invest_sessions WHERE is_active = 1");
$sessions = $stmt->fetchAll(PDO::FETCH_OBJ);

echo "<p>Encontrados " . count($sessions) . " jogadores ativos.</p><hr>";

foreach ($sessions as $session) {
    echo "<strong>Processando Aluno ID: {$session->student_id}</strong><br>";
    
    // Valores do banco
    $investido = [
        'Renda Fixa (0.8%)' => (float)$session->investment_renda_fixa,
        'Multimercado (1.2%)' => (float)$session->investment_multimercado,
        'Renda Variável (1.5%)' => (float)$session->investment_renda_variavel,
        'Cambial (2.1%)' => (float)$session->investment_cambial
    ];
    
    // Taxas fixas para teste (ignorando tabela de config para isolar o problema)
    $taxas = [0.008, 0.012, 0.015, 0.021];
    $valores = array_values($investido);
    
    $lucroTotal = 0;
    $detalhes = [];
    
    $i = 0;
    foreach ($investido as $nome => $valor) {
        if ($valor > 0) {
            $ganho = $valor * $taxas[$i];
            $lucroTotal += $ganho;
            $detalhes[] = "$nome: D$ $valor gera +D$ " . number_format($ganho, 4);
        }
        $i++;
    }
    
    if ($lucroTotal > 0) {
        echo implode("<br>", $detalhes) . "<br>";
        echo "💰 <strong>Lucro Calculado: D$ " . number_format($lucroTotal, 2) . "</strong><br>";
        
        // CÁLCULO FINAL
        $novoPendente = (float)$session->pending_income + $lucroTotal;
        
        // UPDATE DIRETO (Pula validações do Model para testar o banco)
        try {
            $sql = "UPDATE invest_sessions SET pending_income = :novo, current_week = current_week + 1 WHERE id = :id";
            $update = Connect::getInstance()->prepare($sql);
            $update->bindValue(":novo", $novoPendente);
            $update->bindValue(":id", $session->id);
            $update->execute();
            
            if ($update->rowCount() > 0) {
                echo "<span class='ok'>✅ SUCESSO! Banco atualizado.</span><br>";
                echo "Novo saldo pendente: <strong>D$ " . number_format($novoPendente, 2) . "</strong><br>";
            } else {
                echo "<span class='err'>⚠️ O comando rodou mas nenhuma linha foi afetada. (O valor já estava atualizado?)</span><br>";
            }
            
        } catch (Exception $e) {
            echo "<span class='err'>❌ ERRO SQL: " . $e->getMessage() . "</span><br>";
        }
        
    } else {
        echo "<span class='err'>⚠️ Sem investimentos neste usuário.</span><br>";
    }
    
    echo "<hr>";
}