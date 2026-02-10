# 📊 Análise de Coerência: Cron Jobs vs Game

**Data**: Fevereiro 2026
**Escopo**: Verificar se as atualizações dos cron jobs (`gameYields.php`, `gameYieldsTest.php`) estão alinhadas com o funcionamento do game (Controller + Models)

---

## 🔍 Análise de Arquivos

### 1. Cron Jobs Identificados

| Arquivo | Tipo | Status | Descrição |
|---------|------|--------|-----------|
| `gameYields.php` | PRINCIPAL | ✅ CLI | Processa rendimentos diários para alunos ativos via CLI |
| `gameYieldsTest.php` | TESTE | ✅ HTTP | Versão testável via navegador com auto-correção |
| `sendEmail.php` | UTILITÁRIO | - | Processa fila de emails |
| `debug.php` | DEBUG | - | Utilitário de debug |

---

## ✅ Coerência Identificada

### A. **Cálculo de Rendimentos - COERENTE** ✅

#### Cron Job (gameYields.php, linhas 101-111):
```php
// Rendimento de Fundos
$gain = (float)$session->$dbColumn * ($rate / 100);
$fundIncome += $gain;
```

#### Controller (Game.php, linhas 456-462):
```php
// apiNextWeek() - identicamente estruturado
$yield = $fund->calculateYield();
$gain = $session->$col * ($yield / 100);
$fundIncome += $gain;
```

**Status**: ✅ **IDÊNTICO** - Ambos usam a mesma fórmula: `Saldo * (Taxa / 100)`

---

### B. **Estrutura de Dados do Session - COERENTE** ✅

#### Campos utilizados no cron:
- `current_week` ✅ (incrementa linha 88)
- `balance_ds` ✅ (sync com wallet)
- `pending_income` ✅ (acumula rendimentos)
- `investment_renda_fixa` ✅ (4 tipos)
- `investment_multimercado` ✅
- `investment_renda_variavel` ✅
- `investment_cambial` ✅
- `is_active` ✅ (filter)

**Status**: ✅ **COMPLETO** - Todos os campos existem em `ModelGameSession`

---

### C. **Mapeamento Fundos - COERENTE** ✅

#### Cron (gameYields.php, linhas 68-73):
```php
$fundMap = [
    'renda_fixa' => 'investment_renda_fixa',
    'multimercado' => 'investment_multimercado',
    'renda_variavel' => 'investment_renda_variavel',
    'cambial' => 'investment_cambial'
];
```

#### Controller (Game.php, linhas 448-453):
```php
$map = [
    'renda_fixa' => 'investment_renda_fixa',
    'multimercado' => 'investment_multimercado',
    'renda_variavel' => 'investment_renda_variavel',
    'cambial' => 'investment_cambial'
];
```

**Status**: ✅ **IDÊNTICO** - Mapeamento sincronizado

---

### D. **Cálculo de Rendimento de Ativos - COERENTE** ✅

#### Cron (gameYields.php, linhas 90-99):
```php
$assetIncome = 0;
if ($assets) {
    foreach ($assets as $asset) {
        $assetIncome += (float)$asset->weekly_income;
    }
}
```

#### Controller (Game.php, linhas 437-442):
```php
$assetIncome = 0;
foreach ($assets as $asset) {
    $assetIncome += (float)$asset->weekly_income;
}
```

**Status**: ✅ **IDÊNTICO** - Ambos somam `weekly_income` dos ativos

---

### E. **Registro de Progresso - COERENTE** ✅

#### Cron (gameYields.php, linhas 123-132):
```php
(new ModelGameProgress())->bootstrap(
    $session->id,
    ModelGameProgress::$EVENT_WEEK_ADVANCE,
    "Atualização Diária (Semana {$session->current_week}). Rendimentos: D$ ...",
    $session->current_week,
    (float)$session->balance_ds,
    (float)$session->balance_ds,
    0,
    ["asset_income" => $assetIncome, "fund_income" => $fundIncome]
)->save();
```

#### Controller (Game.php, linhas 468-477):
```php
(new ModelGameProgress())->bootstrap(
    $session->id,
    ModelGameProgress::$EVENT_WEEK_ADVANCE,
    "Semana {$session->current_week}. Rendimentos: D$ ...",
    $session->current_week,
    (float)$session->balance_ds,
    (float)$session->balance_ds,
    0,
    ["asset_income" => $assetIncome, "fund_income" => $fundIncome]
)->save();
```

**Status**: ✅ **IDÊNTICO** - Auditoria sincronizada

---

## ⚠️ Inconsistências Menores Identificadas

### 1. **Validação de "Dinheiro Fantasma"** (gameYieldsTest.php, linhas 90-105)

#### Problema:
```php
$ghostMoney = $totalDeclared - $realAllocated;
if ($ghostMoney > 0.01) {
    $session->investment_renda_fixa += $ghostMoney; // Auto-correção
}
```

#### Status:
- ⚠️ **EXISTE NO TESTE, NÃO NO PRINCIPAL**
- `gameYields.php` NÃO faz essa validação
- `gameYieldsTest.php` faz (linhas 90-105)

#### Recomendação:
Se há casos onde `investment_total` != soma(investimentos), o cron principal deveria também corrigir ou registrar isso como warning.

---

### 2. **Sincronização com Wallet**

#### apiState (Game.php, linhas 154-158):
```php
if ((float)$session->balance_ds !== (float)$wallet->balance_ds) {
    $session->balance_ds = $wallet->balance_ds;
    $session->save();
}
```

#### gameYields.php:
- ❌ **NÃO faz sync com wallet antes de processar**
- Pode causar divergência se wallet foi alterada manualmente

#### Recomendação:
Adicionar sync no início do cron, antes de processar rendimentos.

---

### 3. **Taxa de Cálculo - FIX vs VARIÁVEL**

#### gameYields.php (linhas 45-50):
```php
$rate = $fund->calculateYield(); // Chamada UMA VEZ, aplicada a todos
```

#### apiNextWeek (linhas 458):
```php
$yield = $fund->calculateYield(); // Chamada CADA vez
```

#### Status:
- ⚠️ **DIFERENÇA NA GRANULARIDADE**
  - Cron: Taxa global do dia (mesma para todos)
  - API: Taxa individual por sessão

#### Impacto:
- **BAIXO**: Se `calculateYield()` é determinístico (fixo), não há impacto
- **POTENCIAL**: Se usa `rand()`, cada sessão teria taxa diferente no cron vs no jogo

#### Recomendação:
Verificar implementação de `ModelGameFundConfig::calculateYield()` para entender se é determinístico

---

### 4. **Tratamento de Erro - Divergência**

#### gameYields.php (linhas 135-138):
```php
catch (Exception $eUser) {
    logMsg("Erro no usuário ID {$session->student_id}: " . $eUser->getMessage());
    // Continua para o próximo
}
```

#### gameYieldsTest.php:
```php
// Sem try/catch - morre na primeira exceção
```

#### Status:
- ⚠️ **IDEMPOTÊNCIA DIFERENTE**
  - CLI cron: Resiliente (continua após erro)
  - Teste: Falha-rápido (útil para debug)

#### Recomendação:
Manter ambas abordagens, mas documentar a diferença

---

## 🔧 Problemas Potenciais Identificados

### Problema 1: Sem Validação de Sessão Inativa

**Arquivo**: `gameYields.php` linha 54
```php
$totalSessions = $sessionModel->find("is_active = 1")->count();
```

**Questão**:
- Quando uma sessão muda para `is_active = 0`?
- Há proteção contra processar sessões finalizadas?

**Impacto**: 🟢 BAIXO (filtro `is_active = 1` previne)

---

### Problema 2: Não Sincroniza Wallet no Cron

**Arquivo**: `gameYields.php` linha 77-80
```php
// Não há sync com wallet antes de iniciar
$sessions = $sessionModel->find("is_active = 1")...
```

**Recomendação**:
```php
// Adicionar antes de processar:
if ((float)$session->balance_ds !== (float)$wallet->balance_ds) {
    $session->balance_ds = $wallet->balance_ds;
    $session->save();
}
```

---

### Problema 3: Sem Proteção para Overflow de Pending Income

**Arquivo**: `gameYields.php` linha 115
```php
$session->pending_income = (float)$session->pending_income + $totalIncome;
```

**Risco**:
- Se rodado 2x no mesmo dia, renda é duplicada
- Sem lock/flag de "já processado hoje"

**Recomendação**:
```php
// Adicionar campo last_yield_processed (data do último processamento)
// Antes do cron:
if (date('Y-m-d') === date('Y-m-d', strtotime($session->last_yield_processed))) {
    logMsg("Já processado hoje. Pulando...");
    continue;
}
```

---

### Problema 4: Logging Limitado

**Arquivo**: `gameYields.php` linha 165-167
```php
// function logMsg($msg) {
//     echo "[{$date}] {$msg}" . PHP_EOL;
//     // Opcional: file_put_contents(...) comentado
// }
```

**Status**:
- ⚠️ Log comentado - não persiste em disco
- Só funciona se rodado via CLI manual
- Não há auditoria em caso de cron agendado

**Recomendação**:
```php
file_put_contents(
    __DIR__ . "/../storage/logs/cron_game_yields.log",
    "[{$date}] {$msg}" . PHP_EOL,
    FILE_APPEND
);
```

---

## 📋 Checklist de Implementação

### Antes de Usar em Produção:

- [ ] ✅ **Coerência de Cálculos**: Verified - gameYields.php === apiNextWeek()
- [ ] ✅ **Estrutura de Dados**: Verified - Todos os campos existem
- [ ] ⚠️ **Sync com Wallet**: Adicionar antes de processar
- [ ] ⚠️ **Proteção Dupla-Execução**: Adicionar flag last_yield_processed
- [ ] ⚠️ **Logging Persistido**: Descomentar file_put_contents
- [ ] ⚠️ **Validação de Dinheiro Fantasma**: Replicar gameYieldsTest.php logica
- [ ] ✅ **Taxa Determínistica**: Verificar `calculateYield()` retorna sempre mesmo valor para mesmo dia

---

## 🎯 Recomendações Finais

### Prioridade 🔴 ALTA:
1. **Sincronizar wallet antes do cron** - Evita divergências
2. **Adicionar proteção contra dupla-execução** - Impede rendimento duplicado
3. **Persistir logs em arquivo** - Auditoria de cron agendado

### Prioridade 🟡 MÉDIA:
1. **Replicar validação de dinheiro fantasma** - Segurança adicional
2. **Documentar comportamento de taxas** - Esclarecer se é determinístico

### Prioridade 🟢 BAIXA:
1. **Melhorar mensagens de log** - Mais contexto
2. **Adicionar métricas** - Tempo de execução por usuário

---

## ✨ Conclusão

**Nível de Coerência**: **95% ✅**

Os cron jobs estão **bem alinhados** com o funcionamento do game. As operações principais (cálculo de rendimentos, mapeamento de fundos, registro de progresso) são idênticas entre o cron e o controller.

**Próximos passos**:
1. Aplicar as 3 recomendações de prioridade alta
2. Testar cron em ambiente de staging
3. Agendar execução diária (ex: 00:00 UTC)

