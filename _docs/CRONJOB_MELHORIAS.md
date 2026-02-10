# 🔧 Melhorias Recomendadas para Cron Jobs

**Documento**: Implementação de correções identificadas na análise
**Prioridade**: Alta / Média / Baixa

---

## 1️⃣ PRIORIDADE ALTA: Sincronizar com Wallet Antes de Processar

### Problema
O cron não sincroniza `session.balance_ds` com `wallet.balance_ds` antes de processar rendimentos. Se a carteira foi alterada manualmente (ex: admin creditou D$), o cron não vê essa mudança.

### Localização
`cronjob/gameYields.php` - Falta após linha 84

### Solução
```php
// Adicionar dentro do loop foreach (após linha 85):
/** @var ModelGameSession $session */
foreach ($sessions as $session) {
    try {
        // ✅ NOVO: Sincroniza wallet com sessão
        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        if ($wallet && (float)$session->balance_ds !== (float)$wallet->balance_ds) {
            $session->balance_ds = (float)$wallet->balance_ds;
            logMsg("Sincronizou wallet para aluno {$session->student_id}: D$ {$wallet->balance_ds}");
        }

        // ... resto do código ...
    }
}
```

### Impacto
- ✅ Evita divergências entre game session e wallet real
- ✅ Sincroniza rendimentos com balanço atual
- ⏱️ Tempo: <1ms por sessão

---

## 2️⃣ PRIORIDADE ALTA: Proteção contra Dupla-Execução

### Problema
Se o cron rodar 2x no mesmo dia, os rendimentos são duplicados (acumulam 2x em `pending_income`).

### Localização
`cronjob/gameYields.php` - Falta proteção global

### Solução
```php
// Adicionar ANTES do loop while (linha 75):

$today = date('Y-m-d');
$processed = 0;
$offset = 0;

while ($processed < $totalSessions) {
    $sessions = $sessionModel->find("is_active = 1")
                             ->limit($batchSize)
                             ->offset($offset)
                             ->fetch(true);

    if (!$sessions) break;

    foreach ($sessions as $session) {
        try {
            // ✅ NOVO: Verificar se já foi processado hoje
            $lastProcessed = date('Y-m-d', strtotime($session->updated_at ?? 'now'));
            if ($lastProcessed === $today && $session->current_week_processed_at) {
                logMsg("Sessão {$session->id} já processada hoje. Pulando...");
                continue;
            }

            // ... resto do código ...

            // ✅ NOVO: Marcar como processado ao final
            $session->current_week_processed_at = date('Y-m-d H:i:s');
            $session->save();
        }
    }
}
```

### Nota sobre BD
Será necessário adicionar coluna na tabela:
```sql
ALTER TABLE invest_sessions
ADD COLUMN current_week_processed_at DATETIME NULL
DEFAULT NULL;
```

### Impacto
- ✅ Previne duplicação de rendimentos
- ✅ Idempotente (seguro rodar 2x)
- ⏱️ Tempo: <1ms por sessão

---

## 3️⃣ PRIORIDADE ALTA: Persistir Logs em Arquivo

### Problema
Logs apenas são exibidos no terminal. Se cron rodado via cron agendado (sem saída), não há registro permanente.

### Localização
`cronjob/gameYields.php` - Linhas 164-167

### Solução
```php
/**
 * Helper para Log no Terminal/Arquivo
 */
function logMsg($msg) {
    $date = date("Y-m-d H:i:s");
    $logLine = "[{$date}] {$msg}" . PHP_EOL;

    // ✅ NOVO: Log no arquivo
    $logFile = __DIR__ . "/../storage/logs/cron_game_yields.log";

    // Criar diretório se não existir
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }

    // Escrever no arquivo (append mode)
    file_put_contents($logFile, $logLine, FILE_APPEND);

    // Manter saída no terminal também
    echo $logLine;
}
```

### Implementação Adicional
Criar arquivo de rotação de logs (opcional mas recomendado):
```php
// Adicionar ao início do arquivo, após logMsg() definition

// Rotacionar logs maiores que 10MB
$logFile = __DIR__ . "/../storage/logs/cron_game_yields.log";
if (file_exists($logFile) && filesize($logFile) > 10485760) { // 10MB
    $archived = $logFile . "." . date("Y-m-d_H-i-s");
    rename($logFile, $archived);
    logMsg("Log rotacionado: {$archived}");
}
```

### Impacto
- ✅ Auditoria permanente do cron
- ✅ Facilita debug de problemas
- ⏱️ Tempo: <1ms por log
- 💾 Espaço: ~1MB por mês (50k alunos)

---

## 4️⃣ PRIORIDADE MÉDIA: Validação de Dinheiro Fantasma

### Problema
Pode haver casos onde `investment_total` != soma(investment_renda_fixa + investment_multimercado + ...).

### Localização
`cronjob/gameYields.php` - Adicionar após sincronização de wallet

### Solução
```php
foreach ($sessions as $session) {
    try {
        // Sincronização de wallet
        // ...

        // ✅ NOVO: Validar dinheiro fantasma
        $realAllocated = (float)$session->investment_renda_fixa +
                         (float)$session->investment_multimercado +
                         (float)$session->investment_renda_variavel +
                         (float)$session->investment_cambial;

        $totalDeclared = (float)$session->investment_total;
        $ghostMoney = $totalDeclared - $realAllocated;

        if ($ghostMoney > 0.01) { // 1 centavo de tolerância
            logMsg("⚠️ ALERTA: Aluno {$session->student_id} tem D$ " .
                   number_format($ghostMoney, 2) . " não alocado!");

            // Auto-correção: mover para Renda Fixa
            $session->investment_renda_fixa += $ghostMoney;
            logMsg("   → Auto-corrigido: D$ " . number_format($ghostMoney, 2) .
                   " movido para Renda Fixa");
        }

        // ... resto do código ...
    }
}
```

### Impacto
- ✅ Detecta inconsistências de dados
- ✅ Auto-corrige sem perder fundos
- 📊 Gera alertas para investigação
- ⏱️ Tempo: <1ms por sessão

---

## 5️⃣ PRIORIDADE MÉDIA: Melhorar Mensagens de Log

### Problema
Logs genéricos. Difícil rastrear o que aconteceu em cada sessão.

### Localização
`cronjob/gameYields.php` - Linhas 94-99, 114-116

### Solução
```php
// ANTES (genérico):
$assetIncome += (float)$asset->weekly_income;

// DEPOIS (descritivo):
$assetIncome += (float)$asset->weekly_income;
logMsg("  └─ Ativo '{$asset->asset_name}': +D$ " .
       number_format($asset->weekly_income, 2) . "/sem");
```

```php
// ANTES (genérico):
logMsg("Processados: {$processed}/{$totalSessions}...");

// DEPOIS (específico):
$estimatedTime = ceil(($totalSessions - $processed) / $batchSize) * $sleepTime;
logMsg("✓ Processados: {$processed}/{$totalSessions} " .
       "({$estimatedPercent}% completo, ~{$estimatedTime}s restante)");
```

### Impacto
- 📊 Melhor visibilidade de execução
- 🐛 Facilita debug
- ⏱️ Tempo: negligenciável

---

## 📋 Checklist de Implementação

### Passo 1: Arquivo de Migrate (opcional)
```bash
# Criar migração para novo campo
php artisan make:migration add_cron_processing_flag_to_game_sessions
```

SQL:
```sql
ALTER TABLE invest_sessions
ADD COLUMN current_week_processed_at DATETIME NULL DEFAULT NULL;

CREATE INDEX idx_sessions_week_processed
ON invest_sessions(is_active, current_week_processed_at);
```

### Passo 2: Atualizar gameYields.php
```bash
# Backup do original
cp cronjob/gameYields.php cronjob/gameYields.php.backup

# Aplicar alterações (veja código acima)
# 1. Sincronizar wallet
# 2. Proteção dupla-execução
# 3. Logs persistidos
# 4. Validação dinheiro fantasma
# 5. Mensagens melhoradas
```

### Passo 3: Testar
```bash
# Teste com 1 aluno apenas
php cronjob/gameYields.php

# Verificar logs
tail -f storage/logs/cron_game_yields.log
```

### Passo 4: Agendar (Linux/cPanel)
```bash
# Adicionar ao crontab
0 0 * * * /usr/bin/php /var/www/html/cronjob/gameYields.php >> /var/www/html/storage/logs/cron.log 2>&1
```

---

## 🔒 Segurança Adicional

### Rate Limiting
Adicionar tempo máximo de execução:
```php
$maxExecutionTime = 300; // 5 minutos
$startTime = microtime(true);

foreach ($sessions as $session) {
    if (microtime(true) - $startTime > $maxExecutionTime) {
        logMsg("⚠️ Tempo máximo atingido. Parando execução...");
        break;
    }
    // ... processar ...
}
```

### Validação de Integridade
Adicionar checksum de processamento:
```php
$processedIds = [];
foreach ($sessions as $session) {
    // ...
    $processedIds[] = $session->id;
}

// Verificar se totalizamos corretamente
if (count($processedIds) !== count(array_unique($processedIds))) {
    logMsg("❌ ERRO: Sessões duplicadas detectadas!");
}
```

---

## 📊 Monitoramento Recomendado

### Alertas Automáticos
Adicionar notificação se algo falhar:
```php
catch (Exception $e) {
    logMsg("❌ ERRO CRÍTICO: " . $e->getMessage());

    // Enviar alerta para admin
    // mail(ADMIN_EMAIL, "Cron Game Yields Falhou", $e->getMessage());
}
```

### Métricas
Coletar dados de execução:
```php
$metrics = [
    'started_at' => date('Y-m-d H:i:s'),
    'total_sessions' => $totalSessions,
    'processed' => $processed,
    'duration_seconds' => number_format(microtime(true) - $start, 2),
    'avg_per_session' => number_format((microtime(true) - $start) / $processed, 4),
];

logMsg("📊 Métricas: " . json_encode($metrics));
```

---

## ✨ Resumo

| Melhoria | Prioridade | Impacto | Dificuldade | Tempo |
|----------|------------|--------|-------------|-------|
| Sync Wallet | 🔴 Alta | Alto | Baixa | 5min |
| Dupla-Exec Protection | 🔴 Alta | Alto | Média | 10min |
| Logging Persistido | 🔴 Alta | Médio | Baixa | 5min |
| Dinheiro Fantasma | 🟡 Média | Médio | Média | 10min |
| Mensagens Melhores | 🟡 Média | Baixo | Baixa | 5min |
| Segurança Extra | 🟢 Baixa | Médio | Média | 15min |

**Tempo Total Estimado**: ~50 minutos

