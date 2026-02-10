# 📈 Sistema de Investimentos em Fundos - Beabá Invest

**Data**: Fevereiro 2026
**Escopo**: Como funciona o sistema de investimento em fundos
**Arquivo principal**: `source/Controllers/App/Game.php`

---

## 🎯 Visão Geral

O sistema de investimentos permite que o aluno **aloque seu saldo livre em fundos financeiros** para gerar rendimentos passivos. Diferente dos **ativos** (bens físicos com rendimento fixo), os fundos têm rendimentos que **variam a cada semana** segundo taxas de mercado.

### 4 Tipos de Fundos Disponíveis

| Fundo | Slug | Rendimento | Risco | Descrição |
|-------|------|-----------|-------|-----------|
| **Renda Fixa** | `renda_fixa` | ~0.8%/sem | 🟢 Baixo | Baseado em Selic (Taxa Básica de Juros) |
| **Multimercado** | `multimercado` | ~1.2%/sem | 🟡 Médio | Diversificado em múltiplos ativos |
| **Renda Variável** | `renda_variavel` | ~-0.5%/sem | 🔴 Alto | Bolsa de Valores (B3) - Ações |
| **Cambial** | `cambial` | ~2.1%/sem | 🔴 Alto | Cotação do Dólar Americano |

---

## 💰 Estrutura de Dados

### Tabela: `invest_sessions`

Campos relacionados a investimentos:

```sql
CREATE TABLE invest_sessions (
    id INT PRIMARY KEY,
    student_id INT,

    -- Investimentos em Fundos
    investment_total DECIMAL(10,2),        -- Soma total investida em fundos
    investment_renda_fixa DECIMAL(10,2),   -- D$ alocado em Renda Fixa
    investment_multimercado DECIMAL(10,2), -- D$ alocado em Multimercado
    investment_renda_variavel DECIMAL(10,2), -- D$ alocado em Renda Variável
    investment_cambial DECIMAL(10,2),      -- D$ alocado em Cambial

    -- Saldo
    balance_ds DECIMAL(10,2),              -- Saldo livre (não investido)

    FOREIGN KEY (student_id) REFERENCES students(id)
);
```

### Tabela: `invest_funds_config`

Configuração dos fundos (Read-Only para o game):

```sql
CREATE TABLE invest_funds_config (
    id INT PRIMARY KEY,
    slug VARCHAR(50),                      -- Ex: 'renda_fixa'
    name VARCHAR(100),                     -- Ex: 'Renda Fixa (Selic)'
    min_yield_percent DECIMAL(5,2),        -- Taxa mínima semanal
    max_yield_percent DECIMAL(5,2),        -- Taxa máxima semanal
    category VARCHAR(50),
    is_active TINYINT
);
```

---

## 🔄 Fluxo de Investimento

### 1. **Modal de Investimentos**

O aluno acessa clicando em **"Investimentos"** no sidebar do jogo.

A interface mostra:
- **Saldo Livre**: Dinheiro disponível para investir
- **Total Investido**: Soma de tudo investido em fundos
- **Patrimônio Total**: Saldo Livre + Total Investido
- **Alocação dos Fundos**: Sliders para distribuir o dinheiro entre fundos
- **Gráfico**: Evolução dos fundos nos últimos 30 dias

### 2. **Seleção de Fundos (Alocação)**

O aluno usa **4 sliders** para distribuir a alocação:

```
Renda Fixa:      30%  [========]
Multimercado:    20%  [======]
Renda Variável:  20%  [======]
Cambial:         30%  [========]
Total:          100%  ✅ (Obrigatório somar 100%)
```

**Restrição**: A soma DEVE ser exatamente **100%**. Se não for, o sistema rejeita a operação.

### 3. **Aportar Dinheiro**

O aluno digita um valor em D$ e clica **"Investir"**.

**Exemplo:**
- Aluno tem: D$ 500 de saldo livre
- Quer investir: D$ 200
- Alocação definida: Renda Fixa 40%, Multimercado 30%, Renda Variável 15%, Cambial 15%

**Cálculo:**
```
D$ 200 será distribuído assim:
- Renda Fixa:      200 × (40 / 100) = D$ 80.00
- Multimercado:    200 × (30 / 100) = D$ 60.00
- Renda Variável:  200 × (15 / 100) = D$ 30.00
- Cambial:         200 × (15 / 100) = D$ 30.00

Total:             D$ 200.00 ✅
```

### 4. **Após Investimento**

```
ANTES:
- Saldo Livre:      D$ 500.00
- Total Investido:  D$ 100.00 (de investimentos anteriores)
- Patrimônio:       D$ 600.00

DEPOIS (após investir D$ 200):
- Saldo Livre:      D$ 300.00 (500 - 200)
- Total Investido:  D$ 300.00 (100 + 200)
- Patrimônio:       D$ 600.00 (continua igual)
```

---

## 📊 Cálculo de Rendimentos Semanais

### 1. **Taxa de Rendimento**

A cada semana, cada fundo gera uma taxa de rendimento:

```php
// Classe ModelGameFundConfig::calculateYield()

$min = (float)$this->min_yield_percent;    // Ex: 0.5%
$max = (float)$this->max_yield_percent;    // Ex: 1.2%

if ($min === $max) {
    return $min;  // Taxa fixa
} else {
    // Taxa aleatória entre min e max
    $rand = rand($min * 100, $max * 100);
    return $rand / 100;
}
```

**Exemplo:**
- Renda Fixa: min=0.5%, max=0.8%
- Semana 1: sorteia 0.7%
- Semana 2: sorteia 0.5%
- Semana 3: sorteia 0.8%

### 2. **Cálculo do Ganho Semanal**

```
ganho = saldo_investido × (taxa_semanal / 100)
```

**Exemplo Completo:**

```
Aluno investiu:
- Renda Fixa (D$ 80) com taxa 0.8% = 80 × 0.008 = D$ 0.64
- Multimercado (D$ 60) com taxa 1.2% = 60 × 0.012 = D$ 0.72
- Renda Variável (D$ 30) com taxa -0.5% = 30 × (-0.005) = -D$ 0.15
- Cambial (D$ 30) com taxa 2.1% = 30 × 0.021 = D$ 0.63

TOTAL GANHO SEMANA: D$ 0.64 + 0.72 - 0.15 + 0.63 = D$ 1.84
```

### 3. **Acúmulo em pending_income**

O ganho total é **acumulado** em `pending_income` (junto com rendimentos de ativos):

```
pending_income += total_ganho_semana
```

---

## 🏦 Resgate/Saque de Fundos

### Proporção de Resgate

O aluno pode **resgatar** (sacar) seu dinheiro dos fundos a qualquer hora.

Quando resgata, **a proporção de cada fundo é mantida**:

```php
$ratio = $amount / $session->investment_total;

// Exemplo:
// investment_total = D$ 300
// Quer resgatar = D$ 150
// ratio = 150 / 300 = 0.5 (resgata 50% de cada fundo)

// Se tinha:
// - Renda Fixa: D$ 80
// - Multimercado: D$ 60
// - Renda Variável: D$ 30
// - Cambial: D$ 30

// Depois do resgate:
// - Renda Fixa: 80 × 0.5 = D$ 40
// - Multimercado: 60 × 0.5 = D$ 30
// - Renda Variável: 30 × 0.5 = D$ 15
// - Cambial: 30 × 0.5 = D$ 15
// Total resgatado: D$ 100
```

### Fluxo de Resgate

1. Aluno clica em **"Resgatar"**
2. Digita o valor que quer resgatar
3. Sistema valida:
   - ✅ Valor > 0
   - ✅ Valor ≤ Total Investido
4. Calcula proporção de cada fundo
5. Reduz cada fundo proporcionalmente
6. Credita o valor na carteira real (wallet)
7. Registra evento no histórico

---

## 🔢 Exemplo Completo: 4 Semanas de Investimento

### Semana 1: Aporte Inicial

```
Aporta: D$ 200
Alocação: RF 50%, MM 30%, RV 10%, Cambial 10%

investment_renda_fixa = D$ 100
investment_multimercado = D$ 60
investment_renda_variavel = D$ 20
investment_cambial = D$ 20
investment_total = D$ 200

Taxas da semana: RF 0.8%, MM 1.2%, RV -0.3%, Cambial 2.0%
Ganhos: 0.80 + 0.72 - 0.06 + 0.40 = D$ 1.86
pending_income: D$ 1.86
```

### Semana 2: Crescimento + Novo Aporte

```
Aporta mais: D$ 100
Nova alocação: RF 40%, MM 40%, RV 10%, Cambial 10%

investment_renda_fixa = 100 + 40 = D$ 140
investment_multimercado = 60 + 40 = D$ 100
investment_renda_variavel = 20 + 10 = D$ 30
investment_cambial = 20 + 10 = D$ 30
investment_total = D$ 300

Taxas: RF 0.7%, MM 1.0%, RV 0.2%, Cambial 1.8%
Ganhos: 0.98 + 1.00 + 0.06 + 0.54 = D$ 2.58
pending_income: 1.86 + 2.58 = D$ 4.44
```

### Semana 3: Resgate Parcial

```
Resgata: D$ 100
ratio = 100 / 300 = 0.333 (resgata 33.3% de cada fundo)

investment_renda_fixa = 140 × 0.667 = D$ 93.38
investment_multimercado = 100 × 0.667 = D$ 66.70
investment_renda_variavel = 30 × 0.667 = D$ 20.01
investment_cambial = 30 × 0.667 = D$ 20.01
investment_total = D$ 200.10 (reduzido)

Saldo resgatado: +D$ 100 na carteira
pending_income: D$ 4.44 + (novos ganhos)
```

---

## 🧮 Fórmulas Principais

### Investimento Inicial
```
valor_por_fundo = valor_total × (percentual_alocacao / 100)
```

### Rendimento Semanal
```
ganho_fundo = investment_valor × (taxa_semanal / 100)
ganho_total = Σ(ganho_fundo) para todos os fundos
```

### Resgate Proporcional
```
ratio = valor_resgate / investment_total
novo_valor_fundo = valor_fundo × (1 - ratio)
```

### Patrimônio Total
```
patrimonio = balance_ds + investment_total
```

---

## 📋 Rotas da API

| Método | Rota | Função | Descrição |
|--------|------|--------|-----------|
| POST | `/game/api/invest` | `apiInvest()` | Aportar dinheiro em fundos |
| POST | `/game/api/withdraw` | `apiWithdraw()` | Resgatar de fundos |
| GET | `/game/api/state` | `apiState()` | Buscar estado atual (inclui investimentos) |

---

## 🎓 Exemplos de Uso

### JavaScript - Investir

```javascript
function investir() {
    const valor = parseFloat($('#valor-investir').val());

    const alocacao = {
        rendaFixa: parseInt($('#slider-renda-fixa').val()),
        multimercado: parseInt($('#slider-multimercado').val()),
        rendaVariavel: parseInt($('#slider-renda-variavel').val()),
        cambial: parseInt($('#slider-cambial').val())
    };

    // Validar se soma 100%
    const total = Object.values(alocacao).reduce((a, b) => a + b, 0);
    if (total !== 100) {
        alert('Alocação deve somar 100%!');
        return;
    }

    $.post(baseUrl + "/game/api/invest", {
        amount: valor,
        allocation: alocacao
    }, function(response) {
        if (response.success) {
            estado.investimentos.total = parseFloat(response.invested);
            estado.saldo = parseFloat(response.balance);
            atualizarInterface();
            alert('Investimento realizado!');
        } else {
            alert('Erro: ' + response.error);
        }
    });
}
```

### JavaScript - Resgatar

```javascript
function resgatar() {
    const valor = parseFloat($('#valor-investir').val());

    $.post(baseUrl + "/game/api/withdraw", {
        amount: valor
    }, function(response) {
        if (response.success) {
            estado.investimentos.total = parseFloat(response.invested);
            estado.saldo = parseFloat(response.balance);
            atualizarInterface();
            alert('Resgate realizado!');
        } else {
            alert('Erro: ' + response.error);
        }
    });
}
```

---

## ⚠️ Validações

| Validação | Erro | Solução |
|-----------|------|---------|
| Alocação != 100% | `"Alocação deve somar 100%."` | Ajustar sliders |
| Valor <= 0 | `"Valor inválido."` | Digitar valor > 0 |
| Saldo insuficiente | `"Saldo insuficiente na Carteira."` | Esperar rendimentos ou vender ativos |
| Resgate > Total | `"Valor inválido ou insuficiente..."` | Resgatar valor menor |

---

## 🔐 Segurança

- ✅ Validação de alocação (deve somar 100%)
- ✅ Validação de saldo suficiente
- ✅ Proporção de resgate mantida (não há favoritos)
- ✅ Registro de eventos (auditoria)
- ✅ Sincronização com wallet real
- ✅ Parâmetros nomeados contra SQL injection

---

## 📊 Histórico e Progresso

Cada operação de investimento é registrada:

```php
(new ModelGameProgress())->bootstrap(
    $session->id,
    ModelGameProgress::$EVENT_INVEST_FUND,
    "Investiu D$ 200",
    $session->current_week,
    $oldBalance,
    $newBalance,
    $amount,
    ["allocation" => $allocation]
);
```

**Disponível em**: Modal de Histórico / Timeline do game

---

## 🎯 Objetivos Pedagógicos

Este sistema ensina:

1. **Diversificação de Investimentos** - 4 fundos com risco/retorno diferentes
2. **Volatilidade** - Taxas variam (Renda Variável pode ter ganho negativo)
3. **Acúmulo de Capital** - Rendimento composto ao longo das semanas
4. **Resgate Proporcional** - Manutenção de proporções ao resgatar
5. **Trade-off Risco/Retorno** - Fundos "seguros" vs "arriscados"

---

## 🚀 Possíveis Melhorias Futuras

1. **Histórico Detalhado** - Gráfico com evolução por fundo
2. **Rebalanceamento** - Opção de ajustar proporção mantendo total
3. **Simulador** - "E se eu tivesse investido diferente?"
4. **Comparação com Mercado** - Comparar ganhos com índices reais
5. **Aversão ao Risco** - Quizz para sugerir alocação automática
6. **Fees de Resgate** - Cobrar taxa ao resgatar (custo real)

---

## ✨ Conclusão

O sistema de investimentos em fundos é a **parte educativa central do Beabá Invest**. Permite que o aluno experimente:

- ✅ Como fundos funcionam na prática
- ✅ Impacto da volatilidade do mercado
- ✅ Importância da diversificação
- ✅ Acumulação de riqueza ao longo do tempo
- ✅ Decisões financeiras reais

Todos em um ambiente gamificado, seguro e educacional! 🎮📚💰

