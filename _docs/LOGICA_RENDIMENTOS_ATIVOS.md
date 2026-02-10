# 📊 Lógica de Rendimentos dos Ativos - Beabá Invest

**Data**: Fevereiro 2026
**Escopo**: Explicar como os rendimentos dos ativos funcionam no game
**Arquivo principal**: `source/Controllers/App/Game.php`

---

## 🎯 Visão Geral

No Beabá Invest, **"Rendimentos Disponíveis"** refere-se ao dinheiro que o aluno **acumulou** através dos seus ativos e fundos de investimento, mas **ainda não coletou** (ainda está em `pending_income`).

Essa quantidade aumenta automaticamente a cada **semana** que passa no jogo, e o aluno pode **coletar** esse dinheiro para aumentar seu saldo na carteira.

---

## 💼 Componentes do Sistema de Rendimentos

### 1. **Ativos (Assets)**

**Tabela**: `invest_assets`

Os ativos são **bens físicos** que o aluno compra no tabuleiro do jogo (Ex: Bicicleta, Fone de Ouvido, Computador, Casa, etc.).

#### Quando um ativo é comprado:

```php
(new ModelGameAsset())->bootstrap(
    $session->id,              // Identificador da sessão
    $tile->position,           // Posição no tabuleiro
    $tile->name,               // Nome do ativo (Ex: "Bicicleta")
    $tile->purchase_price,     // Preço pago (Ex: 150 D$)
    $tile->weekly_yield_percent, // Rendimento % por semana (Ex: 5%)
    $session->current_week     // Semana de compra
)
```

#### Campos principais do ativo:

| Campo | Tipo | Descrição | Exemplo |
|-------|------|-----------|---------|
| `session_id` | int | ID da sessão de jogo | 1 |
| `board_position_id` | int | Posição no tabuleiro | 5 |
| `asset_name` | string | Nome do bem | "Bicicleta" |
| `purchase_price` | float | Valor pago | 150.00 |
| `weekly_yield_percent` | float | Rendimento % por semana | 5.0 |
| `weekly_income` | float | **Calculado automaticamente** | 7.50 |
| `purchased_at_week` | int | Semana de compra | 2 |

### 2. **Cálculo Automático de Rendimento Semanal**

Quando o ativo é criado, o `weekly_income` é **calculado automaticamente**:

```php
// Código na classe ModelGameAsset::bootstrap()
$this->weekly_income = ($purchase_price * ($weekly_yield_percent / 100));

// Exemplo real:
// weekly_income = 150 * (5 / 100) = 150 * 0.05 = 7.50 D$ por semana
```

**Fórmula:**
```
weekly_income = purchase_price × (weekly_yield_percent / 100)
```

**Exemplo:**
- Aluno compra uma Bicicleta por **D$ 150**
- Rendimento configurado: **5% ao mês**
- Rendimento semanal: **150 × 0.05 = D$ 7.50 por semana**

### 3. **Rendimentos de Fundos de Investimento**

**Tabela**: `invest_funds_config`

Além dos ativos, o aluno pode alocar seu saldo em **4 fundos diferentes**:

1. **Renda Fixa** (Selic) - `investment_renda_fixa`
2. **Multimercado** - `investment_multimercado`
3. **Renda Variável** (B3) - `investment_renda_variavel`
4. **Cambial** (Dólar) - `investment_cambial`

#### Cálculo de rendimento dos fundos:

```php
// Código no apiNextWeek()
foreach ($fundsConfig as $fund) {
    $col = $map[$fund->slug] ?? null; // Ex: 'investment_renda_fixa'

    if ($col && $session->$col > 0) {
        $yield = $fund->calculateYield(); // Taxa do fundo (Ex: 0.8%)
        $gain = $session->$col * ($yield / 100); // Cálculo
        $fundIncome += $gain;
    }
}
```

**Fórmula:**
```
fund_income = saldo_alocado × (taxa_semanal / 100)
```

**Exemplo:**
- Aluno aloca **D$ 500** em Renda Fixa
- Taxa semanal: **0.8%**
- Rendimento semanal: **500 × 0.008 = D$ 4.00**

---

## 📈 Fluxo Completo de Rendimento Semanal

### Passo 1: Avançar Semana (Evento do Jogo)

Quando o aluno clica em **"Jogar Dados"** ou **"Avançar Semana"**, a função `apiNextWeek()` é acionada:

```javascript
// frontend (game.js)
function avancarSemana() {
    $.ajax({
        url: baseUrl + '/api/game/next-week',
        method: 'POST',
        // ...
    });
}
```

### Passo 2: Cálculo de Ativos

```php
// Controller Game.php::apiNextWeek()

$assets = (new ModelGameAsset())->findBySession($session->id);
$assetIncome = 0;

foreach ($assets as $asset) {
    $assetIncome += (float)$asset->weekly_income; // Soma todos os ativos
}

// Exemplo:
// Ativo 1: Bicicleta = D$ 7.50
// Ativo 2: Fone = D$ 5.00
// Total Assets: D$ 12.50
```

### Passo 3: Cálculo de Fundos

```php
$fundIncome = 0;

foreach ($fundsConfig as $fund) {
    $col = $map[$fund->slug] ?? null;

    if ($col && $session->$col > 0) {
        $yield = $fund->calculateYield();
        $gain = $session->$col * ($yield / 100);
        $fundIncome += $gain;
    }
}

// Exemplo:
// Renda Fixa (D$ 500 × 0.8%) = D$ 4.00
// Multimercado (D$ 300 × 1.2%) = D$ 3.60
// Total Funds: D$ 7.60
```

### Passo 4: Acumular em pending_income

```php
$totalIncome = $assetIncome + $fundIncome; // D$ 12.50 + D$ 7.60 = D$ 20.10

$session->pending_income += $totalIncome; // Acumula
$session->save();

// pending_income anterior: D$ 50.00
// pending_income novo: D$ 50.00 + D$ 20.10 = D$ 70.10
```

### Passo 5: Registrar Evento

```php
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
```

---

## 💵 Coleta de Rendimentos

### Estado Anterior à Coleta

```
Saldo Livre (balance_ds): D$ 500.00
Rendimentos Pendentes (pending_income): D$ 70.10
```

### Quando o aluno clica em "Coletar Rendimentos"

```php
// Controller Game.php::apiCollect()

$session = $this->getSession();
$wallet = (new ModelWallet())->findByStudent($session->student_id);

if ($session->pending_income <= 0) {
    return error("Nada a coletar.");
}

$amount = (float)$session->pending_income; // D$ 70.10

// Credita na carteira real
if (!$wallet->credit($amount)) {
    return error("Erro ao processar crédito.");
}

// Sincroniza a sessão
$session->balance_ds = $wallet->balance_ds; // Novo saldo: D$ 570.10
$session->total_earned += $amount; // Histórico total
$session->pending_income = 0; // Limpa pendentes
$session->save();
```

### Estado Após Coleta

```
Saldo Livre (balance_ds): D$ 570.10 ✅ (Aumentou)
Rendimentos Pendentes (pending_income): D$ 0.00 (Zerou)
```

---

## 🔄 Fluxo do Cron Job (Automático)

O arquivo `cronjob/gameYields.php` executa automaticamente **a cada dia** (recomendado: 00:00 UTC) para processar rendimentos de todos os alunos:

```php
// cronjob/gameYields.php

while ($processed < $totalSessions) {
    $sessions = $sessionModel->find("is_active = 1")
                             ->limit($batchSize)
                             ->offset($offset)
                             ->fetch(true);

    foreach ($sessions as $session) {
        // 1. Sincronizar com Wallet
        $wallet = (new ModelWallet())->findByStudent($session->student_id);
        if ($wallet && (float)$session->balance_ds !== (float)$wallet->balance_ds) {
            $session->balance_ds = (float)$wallet->balance_ds;
        }

        // 2. Verificar se já foi processado hoje
        $lastProcessedDate = date('Y-m-d', strtotime($session->updated_at ?? 'now'));
        if ($lastProcessedDate === date('Y-m-d')) {
            continue; // Pula se já foi processado
        }

        // 3. Avançar semana
        $session->current_week++;

        // 4. Calcular rendimentos (mesmo algoritmo do apiNextWeek)
        $assetIncome = 0;
        foreach ($assets as $asset) {
            $assetIncome += (float)$asset->weekly_income;
        }

        $fundIncome = 0;
        foreach ($dailyRates as $slug => $rate) {
            $dbColumn = $fundMap[$slug] ?? null;
            if ($dbColumn && $session->$dbColumn > 0) {
                $gain = (float)$session->$dbColumn * ($rate / 100);
                $fundIncome += $gain;
            }
        }

        // 5. Acumular
        $totalIncome = $assetIncome + $fundIncome;
        $session->pending_income += $totalIncome;
        $session->save();
    }
}
```

---

## 📊 Exemplo Prático Completo

### Cenário: Aluno de 30 Dias no Game

#### Semana 1
```
Ativos comprados:
- Bicicleta (D$ 150 × 5%) = D$ 7.50/sem
- Fone (D$ 100 × 4%) = D$ 4.00/sem
Total Assets: D$ 11.50/sem

Fundos alocados:
- Renda Fixa: D$ 200 (0.8%/sem) = D$ 1.60/sem
- Multimercado: D$ 150 (1.2%/sem) = D$ 1.80/sem
Total Funds: D$ 3.40/sem

RENDIMENTO TOTAL SEMANA 1: D$ 11.50 + D$ 3.40 = D$ 14.90
pending_income: 0 → 14.90
```

#### Semana 2
```
(Mesmo catálogo de ativos, pois nada foi vendido)
RENDIMENTO TOTAL SEMANA 2: D$ 14.90
pending_income: 14.90 → 29.80
```

#### Semana 3
```
Aluno compra novo ativo:
- Computador (D$ 300 × 6%) = D$ 18.00/sem

Ativos agora:
- Bicicleta: D$ 7.50
- Fone: D$ 4.00
- Computador: D$ 18.00
Total Assets: D$ 29.50/sem

Fundos: D$ 3.40/sem (iguais)

RENDIMENTO TOTAL SEMANA 3: D$ 29.50 + D$ 3.40 = D$ 32.90
pending_income: 29.80 → 62.70
```

#### Aluno Coleta Rendimentos na Semana 3
```
ANTES:
- balance_ds: D$ 500.00
- pending_income: D$ 62.70

COLETA: D$ 62.70

DEPOIS:
- balance_ds: D$ 562.70 ✅
- pending_income: D$ 0.00
```

#### Semanas 4-5 (Sem novos ativos)
```
Semana 4: pending_income = D$ 32.90
Semana 5: pending_income = D$ 65.80

Outro aluno coleta: D$ 65.80 é adicionado ao balance_ds
```

---

## 🔐 Garantias do Sistema

### 1. **Sincronização com Wallet Real**
- Antes de processar rendimentos, o `balance_ds` é sincronizado com a `wallet.balance_ds`
- Impede divergências se a carteira foi alterada manualmente

### 2. **Proteção Contra Dupla-Execução**
- O cron verifica se a sessão já foi processada **no mesmo dia**
- Usa `updated_at` para determinar a data da última execução
- Idempotente (seguro rodar múltiplas vezes)

### 3. **Validação de Dinheiro Fantasma**
- Verifica se `investment_total` != soma dos fundos alocados
- Auto-corrige movendo saldo excedente para Renda Fixa

### 4. **Logging Completo**
- Cada operação é registrada em `storage/logs/cron_game_yields.log`
- Auditoria total de quando e quanto foi processado

---

## 🎮 Visualização no Frontend

### Card "Rendimentos Disponíveis"

Na página do game, o card mostra:

```html
<div class="invest-rendimentos-card" onclick="abrirCarteira()">
    <div class="invest-rendimentos-card-label">Rendimentos Disponíveis</div>
    <div class="invest-rendimentos-card-value" id="rendimentos-pendentes">
        D$ 62.70  <!-- Este valor é session.pending_income -->
    </div>
</div>
```

**JavaScript para atualizar:**
```javascript
function aplicarEstado(data) {
    // ... outros dados
    document.getElementById('rendimentos-pendentes').textContent =
        'D$ ' + parseFloat(data.rendimentosPendentes || 0).toFixed(2);
}
```

---

## 📋 Tabelas Relacionadas

| Tabela | Descrição |
|--------|-----------|
| `invest_sessions` | Estado do jogo (balance_ds, pending_income, etc) |
| `invest_assets` | Ativos comprados (com weekly_income calculado) |
| `invest_board_config` | Configuração dos ativos (preços, yields) |
| `invest_funds_config` | Configuração dos fundos (taxas) |
| `invest_progress` | Log de cada semana/evento |
| `wallets` | Saldo real do aluno (fora do jogo) |
| `transactions` | Histórico de débitos/créditos |

---

## 🚀 Próximos Passos (Opcional)

### Melhorias Futuras
1. **Dashboard de Ativos** - Visualizar cada ativo e seu rendimento individual
2. **Simulador de Rendimentos** - Prever ganhos nos próximos N dias
3. **Histórico de Coletas** - Ver quando e quanto foi coletado
4. **Alertas** - Notificar quando há rendimentos disponíveis
5. **Resgate Parcial** - Coletar apenas parte dos rendimentos

---

## 📞 Suporte

**Arquivo principal**: `source/Controllers/App/Game.php`
**Métodos importantes**:
- `apiNextWeek()` - Calcula rendimentos da semana
- `apiCollect()` - Coleta rendimentos para carteira
- `invest()` - View principal do game

**Cron Job**: `cronjob/gameYields.php`
**Logs**: `storage/logs/cron_game_yields.log`

---

## ✨ Conclusão

O sistema de **Rendimentos Disponíveis** é um fluxo bem estruturado onde:

1. **Ativos geram renda** baseado em seu preço e percentual configurado
2. **Fundos geram renda** baseado em taxa de mercado
3. **Rendimento acumula** em `pending_income` a cada semana
4. **Aluno coleta** quando quiser, aumentando seu saldo real
5. **Cron automático** processa todos os alunos diariamente

O valor mostrado em "Rendimentos Disponíveis" é simplesmente **o saldo acumulado ainda não coletado**! 🎉

