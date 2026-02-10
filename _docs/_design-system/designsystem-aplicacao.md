```markdown
# 📘 GUIA DE APLICAÇÃO DO DESIGN SYSTEM - BEABÁ DO DINDIN

## 🎯 Objetivo
Este guia explica como aplicar o Design System v2.0 para que suas páginas fiquem **EXATAMENTE** como as telas de referência.

---

## 🎨 1. ESTRUTURA BASE DA PÁGINA

### 1.1 HTML Base
```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beabá do Dindin</title>
    <link rel="stylesheet" href="design-system.css">
</head>
<body>
    <!-- Conteúdo aqui -->
</body>
</html>
```

### 1.2 Background da Página

- **SEMPRE** use a cor de fundo: `background-color: #FAF8F5`
- Aplique diretamente no `<body>` ou em container principal
- Não use `background-color: white` no body

```html
<body>
    <!-- O body já tem o background correto pelo CSS -->
</body>
```

---

## 🧭 2. NAVBAR (CABEÇALHO)

### 2.1 Estrutura Completa

```html
<nav class="navbar">
    <!-- Logo -->
    <div class="navbar-brand">
        <img src="logo.svg" alt="Beabá do Dindin" class="navbar-brand">
    </div>

    <!-- Links de Navegação (Desktop) -->
    <ul class="navbar-nav">
        <li><a href="#" class="navbar-link active">Dashboard</a></li>
        <li><a href="#" class="navbar-link">Módulos</a></li>
        <li><a href="#" class="navbar-link">Carteira Digital</a></li>
        <li><a href="#" class="navbar-link">Suporte</a></li>
    </ul>

    <!-- Ações do Usuário -->
    <div class="navbar-actions">
        <button class="navbar-toggle">🔔</button>
        <div class="navbar-avatar">JD</div>
    </div>
</nav>
```

### 2.2 Especificações Visuais

- **Altura do Logo**: 40px
- **Padding da Navbar**: 16px 40px
- **Gap entre links**: 32px (--space-8)
- **Cor do link ativo**: --brand-orange
- **Background**: rgba(255, 255, 255, 0.95) com backdrop-filter: blur(10px)
- **Border-bottom**: 1px solid rgba(0, 0, 0, 0.05)

---

## 📦 3. CARDS

### 3.1 Card Padrão (Branco)

```html
<div class="card">
    <div class="card-header">
        <p class="card-subtitle">CATEGORIA</p>
        <h3 class="card-title">Título do Card</h3>
    </div>
    <div class="card-body">
        <p class="card-text">Descrição do conteúdo aqui.</p>
    </div>
    <div class="card-footer">
        <button class="btn btn-primary btn-md">Ação</button>
    </div>
</div>
```

**Especificações:**

- Background: `#FFFFFF` (--bg-card-white)
- Border-radius: `28px` (--radius-card)
- Padding: `32px` (--space-8)
- Box-shadow: `0 2px 8px rgba(0, 0, 0, 0.08)`
- Border: `3px solid transparent`

### 3.2 Card com Borda Cyan

```html
<div class="card card-cyan-border">
    <!-- Conteúdo -->
</div>
```

- Border: `3px solid #2DD4BF`

### 3.3 Card com Borda Pink (Bloqueado)

```html
<div class="card card-pink-border">
    <!-- Conteúdo -->
</div>
```

- Border: `3px solid #EF9A9A`

### 3.4 Carteira Digital Card (Gradiente Laranja)

```html
<div class="carteira-digital-card">
    <p class="carteira-digital-label">SALDO DISPONÍVEL</p>
    <h2 class="carteira-digital-value">R$ 150,00</h2>
    <p class="carteira-digital-description">
        Esse é o valor que você possui em sua carteira digital.
    </p>
</div>
```

**Especificações:**

- Background: `linear-gradient(135deg, #F26522 0%, #FF6633 100%)`
- Color: `#FFFFFF`
- Padding: `32px`
- Border-radius: `28px`
- Box-shadow: `0 4px 12px rgba(242, 101, 34, 0.2)`

### 3.5 Card de Módulo

```html
<div class="module-card card">
    <div class="module-card-badge bloqueado">
        🔒 BLOQUEADO
    </div>
    <h4 class="module-card-title">Módulo 1: Introdução</h4>
    <p class="module-card-aulas">8 aulas</p>

    <ul class="lesson-list">
        <li class="lesson-item">
            <div class="lesson-item-checkbox checked"></div>
            <span>Aula 1: Bem-vindo</span>
        </li>
        <li class="lesson-item">
            <div class="lesson-item-checkbox"></div>
            <span>Aula 2: O que é educação financeira?</span>
        </li>
    </ul>

    <div class="reward-box-outline">
        <p class="reward-box-outline-label">RECOMPENSA</p>
        <p class="reward-box-outline-value">R$ 10,00</p>
    </div>

    <button class="btn btn-pink btn-block btn-md">BLOQUEADO</button>
</div>
```

### 3.6 Card de Dashboard (Info Cards)

```html
<div class="dashboard-card card">
    <div class="dashboard-card-icon">📚</div>
    <h5 class="dashboard-card-title">Módulos Concluídos</h5>
    <p class="dashboard-card-value">3/8</p>
    <p class="dashboard-card-description">
        Continue progredindo para desbloquear novos conteúdos
    </p>
</div>
```

---

## 🔘 4. BOTÕES

### 4.1 Botão Primário (Cyan)

```html
<button class="btn btn-primary btn-md">COMEÇAR MÓDULO</button>
```

- Background: `#2DD4BF`
- Hover: `#14B8A6`

### 4.2 Botão Laranja

```html
<button class="btn btn-orange btn-md">RESGATAR AGORA</button>
```

- Background: `#F26522`
- Hover: `#FF6633`

### 4.3 Botão Pink/Coral (Bloqueado)

```html
<button class="btn btn-pink btn-md">BLOQUEADO</button>
```

- Background: `#EF9A9A`
- Usado para estados desabilitados/bloqueados

### 4.4 Tamanhos de Botões

```html
<!-- Pequeno -->
<button class="btn btn-primary btn-sm">BOTÃO</button>

<!-- Médio (padrão) -->
<button class="btn btn-primary btn-md">BOTÃO</button>

<!-- Grande -->
<button class="btn btn-primary btn-lg">BOTÃO</button>

<!-- Largura Total -->
<button class="btn btn-primary btn-md btn-block">BOTÃO</button>
```

**Especificações dos Tamanhos:**

- **Small**: padding `10px 24px`, font-size `11px`
- **Medium**: padding `14px 32px`, font-size `13px`
- **Large**: padding `16px 40px`, font-size `15px`

---

## 🏷️ 5. BADGES E TAGS

### 5.1 Badge de Módulo

```html
<div class="module-card-badge bloqueado">
    🔒 BLOQUEADO
</div>
```

**Variações:**

```html
<!-- Disponível -->
<div class="module-card-badge">
    ✓ DISPONÍVEL
</div>

<!-- Concluído -->
<div class="module-card-badge">
    ✓ CONCLUÍDO
</div>
```

### 5.2 Badge Pequeno

```html
<span class="badge badge-cyan">EM PROGRESSO</span>
<span class="badge badge-orange">NOVO</span>
<span class="badge badge-gray">BLOQUEADO</span>
```

---

## 📊 6. BARRA DE PROGRESSO

### 6.1 Progresso Simples

```html
<div class="progress-wrapper">
    <div class="progress-header">
        <span class="progress-label">Progresso do Módulo</span>
        <span class="progress-value">60%</span>
    </div>
    <div class="progress">
        <div class="progress-bar" style="width: 60%"></div>
    </div>
</div>
```

**Especificações:**

- Altura da barra: `8px`
- Background: `#E5E7EB` (--gray-200)
- Gradiente da barra: `linear-gradient(to right, #F26522, #FF6633)`
- Border-radius: `9999px` (--radius-full)

---

## 💰 7. CAIXAS DE RECOMPENSA

### 7.1 Reward Box Outline (Borda)

```html
<div class="reward-box-outline">
    <p class="reward-box-outline-label">RECOMPENSA</p>
    <p class="reward-box-outline-value">R$ 10,00</p>
</div>
```

- Border: `2px solid #EF9A9A`
- Background: `transparent`
- Color: `#EF9A9A`

### 7.2 Reward Box Filled (Preenchido)

```html
<div class="reward-box">
    <p class="reward-box-label">VOCÊ GANHOU</p>
    <p class="reward-box-value">💰 R$ 25,00</p>
</div>
```

- Background: `#F26522`
- Color: `#FFFFFF`

---

## ℹ️ 8. CAIXAS DE INFORMAÇÃO E ALERTAS

### 8.1 Info Box (Cyan)

```html
<div class="info-box">
    <div class="info-box-icon">ℹ️</div>
    <div class="info-box-content">
        <p class="info-box-text">
            Complete todas as aulas para desbloquear o próximo módulo.
        </p>
    </div>
</div>
```

- Background: `#CCFBF1` (--brand-cyan-bg)
- Border: `2px solid #2DD4BF`

### 8.2 Alert Box (Pink/Vermelho)

```html
<div class="alert-box">
    <p class="alert-box-title">⚠️ Atenção!</p>
    <p class="alert-box-message">
        Este módulo está bloqueado. Complete o módulo anterior para continuar.
    </p>
</div>
```

- Background: `#FEF2F2`
- Border: `2px solid #EF9A9A`

---

## 📝 9. FORMULÁRIOS

### 9.1 Input de Texto

```html
<div class="form-group">
    <label class="form-label" for="nome">Nome Completo</label>
    <input
        type="text"
        id="nome"
        class="form-input"
        placeholder="Digite seu nome"
    >
</div>
```

### 9.2 Select

```html
<div class="form-group">
    <label class="form-label" for="modulo">Selecione o Módulo</label>
    <select id="modulo" class="form-select">
        <option>Módulo 1</option>
        <option>Módulo 2</option>
    </select>
</div>
```

### 9.3 Textarea

```html
<div class="form-group">
    <label class="form-label" for="mensagem">Mensagem</label>
    <textarea
        id="mensagem"
        class="form-textarea"
        placeholder="Digite sua mensagem"
    ></textarea>
</div>
```

**Especificações:**

- Padding: `12px 16px`
- Border: `2px solid #E5E7EB`
- Border-radius: `16px`
- Focus border: `#2DD4BF`
- Focus shadow: `0 0 0 3px rgba(45, 212, 191, 0.1)`

---

## 📄 10. LAYOUT DE PÁGINA

### 10.1 Dashboard Page

```html
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <!-- Conteúdo da navbar -->
    </nav>

    <!-- Container Principal -->
    <div class="container" style="padding-top: 40px; padding-bottom: 80px;">

        <!-- Cabeçalho da Página -->
        <div class="module-header">
            <p class="module-header-label">BEM-VINDO DE VOLTA</p>
            <h1 class="module-header-title">Dashboard</h1>
            <p class="module-header-progress">Seu progresso: 37.5%</p>
        </div>

        <!-- Grid de Cards -->
        <div class="grid grid-cols-3 gap-6">
            <div class="dashboard-card card">
                <!-- Card 1 -->
            </div>
            <div class="dashboard-card card">
                <!-- Card 2 -->
            </div>
            <div class="dashboard-card card">
                <!-- Card 3 -->
            </div>
        </div>

        <!-- Carteira Digital -->
        <div style="margin-top: 48px;">
            <div class="carteira-digital-card">
                <!-- Conteúdo -->
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="footer">
        <!-- Conteúdo do footer -->
    </footer>
</body>
```

### 10.2 Módulos Page

```html
<div class="container" style="padding-top: 40px; padding-bottom: 80px;">

    <!-- Cabeçalho -->
    <div class="module-header">
        <p class="module-header-label">EDUCAÇÃO FINANCEIRA</p>
        <h1 class="module-header-title">Módulos do Curso</h1>
    </div>

    <!-- Grid de Módulos -->
    <div class="grid grid-cols-3 gap-6">
        <!-- Módulo 1 -->
        <div class="module-card card card-cyan-border">
            <!-- Conteúdo -->
        </div>

        <!-- Módulo 2 (Bloqueado) -->
        <div class="module-card card card-pink-border">
            <!-- Conteúdo -->
        </div>

        <!-- Módulo 3 (Bloqueado) -->
        <div class="module-card card card-pink-border">
            <!-- Conteúdo -->
        </div>
    </div>

</div>
```

---

## 🎨 11. CORES - QUANDO USAR

### 11.1 Cores Primárias

**Cyan (#2DD4BF)**

- Botões de ação principal
- Estados "disponível" ou "em progresso"
- Bordas de cards ativos
- Links e elementos interativos

**Laranja (#F26522)**

- Destaques e chamadas para ação
- Valores monetários
- Elementos de recompensa
- Gradientes em cards especiais

### 11.2 Cores de Estado

**Pink/Coral (#EF9A9A)**

- Estados bloqueados
- Alertas e avisos
- Bordas de cards inacessíveis

**Cinza (#E5E7EB, #6B7280)**

- Textos secundários
- Bordas neutras
- Backgrounds de badges neutros

---

## 📐 12. ESPAÇAMENTOS PRINCIPAIS

### 12.1 Margens entre Seções

```css
margin-bottom: 48px; /* --space-12 */
margin-top: 40px; /* --space-10 */
```

### 12.2 Padding de Containers

```css
padding: 40px; /* Desktop */
padding: 20px; /* Mobile */
```

### 12.3 Gaps em Grids

```css
gap: 24px; /* --space-6 - padrão */
gap: 32px; /* --space-8 - maior */
```

---

## 🔤 13. TIPOGRAFIA - HIERARQUIA

### 13.1 Títulos de Página

```html
<h1 class="module-header-title">Título Principal</h1>
```

- Font-size: `32px` (--text-4xl)
- Font-weight: `900` (--font-black)
- Color: `#1F2937` (--beaba-charcoal)

### 13.2 Títulos de Card

```html
<h3 class="card-title">Título do Card</h3>
```

- Font-size: `24px` (--text-2xl)
- Font-weight: `700` (--font-bold)

### 13.3 Labels/Categorias

```html
<p class="card-subtitle">CATEGORIA</p>
```

- Font-size: `11px` (--text-xs)
- Font-weight: `700` (--font-bold)
- Text-transform: `uppercase`
- Letter-spacing: `0.5px`
- Color: `#F26522` (--brand-orange)

### 13.4 Texto Corpo

```html
<p class="card-text">Texto descritivo aqui.</p>
```

- Font-size: `13px` (--text-sm)
- Color: `#6B7280` (--gray-600)
- Line-height: `1.6` (--leading-relaxed)

---

## 🎯 14. FOOTER

### 14.1 Estrutura Completa

```html
<footer class="footer">
    <div class="footer-container">

        <div class="footer-content">
            <!-- Coluna 1: Brand -->
            <div>
                <div class="footer-brand">
                    <img src="logo-white.svg" alt="Beabá do Dindin" class="footer-brand-logo">
                    <p class="footer-brand-text">
                        Educação financeira acessível para todos.
                    </p>
                </div>
            </div>

            <!-- Coluna 2: Links -->
            <div>
                <h6 class="footer-section-title">Links Rápidos</h6>
                <ul class="footer-links">
                    <li><a href="#" class="footer-link">Dashboard</a></li>
                    <li><a href="#" class="footer-link">Módulos</a></li>
                    <li><a href="#" class="footer-link">Carteira Digital</a></li>
                </ul>
            </div>

            <!-- Coluna 3: Contato -->
            <div>
                <h6 class="footer-section-title">Contato</h6>
                <div class="footer-contact-item">
                    📧 contato@beabadodindin.com.br
                </div>
                <div class="footer-contact-item">
                    📱 (11) 9999-9999
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 Beabá do Dindin. Todos os direitos reservados.</p>
        </div>

    </div>
</footer>
```

**Especificações:**

- Background: `#3B4F5F` (--beaba-footer)
- Color: `#FFFFFF`
- Padding: `60px 40px 40px`
- Título das seções: `#2DD4BF` (--brand-cyan)

---

## 📱 15. RESPONSIVIDADE

### 15.1 Breakpoint Mobile (≤ 768px)

```html
<!-- Em Mobile, grids viram 1 coluna -->
<div class="grid grid-cols-3 gap-6">
    <!-- No mobile, vira grid-cols-1 automaticamente -->
</div>
```

### 15.2 Ajustes Mobile

- Container padding: `20px` (ao invés de 40px)
- Navbar padding: `16px 20px`
- Títulos menores: h1 vira `28px` ao invés de `32px`
- Footer: grid de 3 colunas vira 1 coluna

---

## ✅ 16. CHECKLIST DE APLICAÇÃO

### Antes de começar:

- [ ]  Fonte Montserrat importada
- [ ]  Design System CSS incluído
- [ ]  Background da página: `#FAF8F5`

### Navbar:

- [ ]  Altura do logo: 40px
- [ ]  Padding: 16px 40px
- [ ]  Background com blur
- [ ]  Links com gap de 32px

### Cards:

- [ ]  Background: `#FFFFFF`
- [ ]  Border-radius: `28px`
- [ ]  Padding: `32px`
- [ ]  Box-shadow aplicada
- [ ]  Border: `3px solid` quando necessário

### Botões:

- [ ]  Texto em uppercase
- [ ]  Padding correto conforme tamanho
- [ ]  Cores corretas (cyan, laranja, pink)
- [ ]  Border-radius full

### Tipografia:

- [ ]  Labels em uppercase
- [ ]  Font-weights corretos
- [ ]  Letter-spacing em labels (0.5px)
- [ ]  Cores de texto corretas

### Espaçamentos:

- [ ]  Margens entre seções: 48px
- [ ]  Container padding: 40px (desktop)
- [ ]  Gap em grids: 24px
- [ ]  Padding interno de cards: 32px

---

## 🚀 17. EXEMPLO COMPLETO - PÁGINA DE MÓDULOS

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulos - Beabá do Dindin</title>
    <link rel="stylesheet" href="design-system.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <img src="logo.svg" alt="Beabá do Dindin" style="height: 40px;">
        </div>
        <ul class="navbar-nav">
            <li><a href="#" class="navbar-link">Dashboard</a></li>
            <li><a href="#" class="navbar-link active">Módulos</a></li>
            <li><a href="#" class="navbar-link">Carteira Digital</a></li>
            <li><a href="#" class="navbar-link">Suporte</a></li>
        </ul>
        <div class="navbar-actions">
            <button class="navbar-toggle">🔔</button>
            <div class="navbar-avatar">JD</div>
        </div>
    </nav>

    <!-- CONTAINER PRINCIPAL -->
    <div class="container" style="padding-top: 40px; padding-bottom: 80px;">

        <!-- CABEÇALHO -->
        <div class="module-header">
            <p class="module-header-label">EDUCAÇÃO FINANCEIRA</p>
            <h1 class="module-header-title">Módulos do Curso</h1>
            <p class="module-header-progress">Seu progresso: 3/8 módulos concluídos</p>
        </div>

        <!-- INFO BOX -->
        <div class="info-box">
            <div class="info-box-icon">ℹ️</div>
            <div class="info-box-content">
                <p class="info-box-text">
                    Complete as aulas de cada módulo para desbloquear o próximo e ganhar recompensas!
                </p>
            </div>
        </div>

        <!-- GRID DE MÓDULOS -->
        <div class="grid grid-cols-3 gap-6" style="margin-top: 32px;">

            <!-- MÓDULO 1 - DISPONÍVEL -->
            <div class="module-card card card-cyan-border">
                <div class="module-card-badge">
                    ✓ DISPONÍVEL
                </div>
                <h4 class="module-card-title">Módulo 1: Introdução</h4>
                <p class="module-card-aulas">8 aulas</p>

                <ul class="lesson-list">
                    <li class="lesson-item">
                        <div class="lesson-item-checkbox checked"></div>
                        <span>Aula 1: Bem-vindo</span>
                    </li>
                    <li class="lesson-item">
                        <div class="lesson-item-checkbox checked"></div>
                        <span>Aula 2: O que é educação financeira?</span>
                    </li>
                    <li class="lesson-item">
                        <div class="lesson-item-checkbox"></div>
                        <span>Aula 3: Por que é importante?</span>
                    </li>
                </ul>

                <div class="reward-box">
                    <p class="reward-box-label">RECOMPENSA</p>
                    <p class="reward-box-value">💰 R$ 10,00</p>
                </div>

                <button class="btn btn-primary btn-block btn-md">CONTINUAR MÓDULO</button>
            </div>

            <!-- MÓDULO 2 - BLOQUEADO -->
            <div class="module-card card card-pink-border">
                <div class="module-card-badge bloqueado">
                    🔒 BLOQUEADO
                </div>
                <h4 class="module-card-title">Módulo 2: Orçamento</h4>
                <p class="module-card-aulas">10 aulas</p>

                <div class="alert-box">
                    <p class="alert-box-title">⚠️ Módulo Bloqueado</p>
                    <p class="alert-box-message">
                        Complete o Módulo 1 para desbloquear este conteúdo.
                    </p>
                </div>

                <div class="reward-box-outline">
                    <p class="reward-box-outline-label">RECOMPENSA</p>
                    <p class="reward-box-outline-value">R$ 15,00</p>
                </div>

                <button class="btn btn-pink btn-block btn-md" disabled>BLOQUEADO</button>
            </div>

            <!-- MÓDULO 3 - BLOQUEADO -->
            <div class="module-card card card-pink-border">
                <div class="module-card-badge bloqueado">
                    🔒 BLOQUEADO
                </div>
                <h4 class="module-card-title">Módulo 3: Poupança</h4>
                <p class="module-card-aulas">8 aulas</p>

                <div class="alert-box">
                    <p class="alert-box-title">⚠️ Módulo Bloqueado</p>
                    <p class="alert-box-message">
                        Complete os módulos anteriores para desbloquear.
                    </p>
                </div>

                <div class="reward-box-outline">
                    <p class="reward-box-outline-label">RECOMPENSA</p>
                    <p class="reward-box-outline-value">R$ 12,00</p>
                </div>

                <button class="btn btn-pink btn-block btn-md" disabled>BLOQUEADO</button>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div>
                    <div class="footer-brand">
                        <img src="logo-white.svg" alt="Beabá do Dindin" class="footer-brand-logo">
                        <p class="footer-brand-text">
                            Educação financeira acessível para todos.
                        </p>
                    </div>
                </div>
                <div>
                    <h6 class="footer-section-title">Links Rápidos</h6>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Dashboard</a></li>
                        <li><a href="#" class="footer-link">Módulos</a></li>
                        <li><a href="#" class="footer-link">Carteira Digital</a></li>
                    </ul>
                </div>
                <div>
                    <h6 class="footer-section-title">Contato</h6>
                    <div class="footer-contact-item">
                        📧 contato@beabadodindin.com.br
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 Beabá do Dindin. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

</body>
</html>
```

---

## 🎨 18. PALETA DE CORES COMPLETA

### Cores Principais

```
Cyan: #2DD4BF (primário)
Laranja: #F26522 (ações/destaques)
Pink: #EF9A9A (bloqueado/alertas)
```

### Cores de Fundo

```
Página: #FAF8F5
Card Branco: #FFFFFF
Cyan Claro: #CCFBF1
Pink Claro: #FEF2F2
Footer: #3B4F5F
```

### Cores de Texto

```
Principal: #1F2937
Secundário: #6B7280
Terciário: #9CA3AF
```

---

## 📏 19. MEDIDAS EXATAS

### Border Radius

```
Cards: 28px
Botões: 9999px (full)
Inputs: 16px
Badges: 9999px (full)
Boxes: 16px
```

### Sombras

```
Card: 0 2px 8px rgba(0, 0, 0, 0.08)
Card Hover: 0 4px 16px rgba(0, 0, 0, 0.12)
Laranja: 0 4px 12px rgba(242, 101, 34, 0.2)
```

### Bordas

```
Cards: 3px solid
Inputs: 2px solid
Info/Alert Boxes: 2px solid
```

---

## 💡 20. DICAS IMPORTANTES

### ✅ FAÇA:

- Use sempre a fonte Montserrat
- Aplique backgrounds exatos (#FAF8F5 para página, #FFFFFF para cards)
- Mantenha os border-radius de 28px em cards
- Use uppercase em labels e badges
- Aplique letter-spacing de 0.5px em textos uppercase
- Mantenha padding de 32px em cards
- Use as cores exatas (cyan #2DD4BF, laranja #F26522)

### ❌ NÃO FAÇA:

- Não use outras fontes além da Montserrat
- Não altere os border-radius (especialmente dos cards)
- Não use cores aproximadas, use as cores exatas
- Não esqueça do backdrop-filter na navbar
- Não use box-shadows genéricos
- Não misture padrões de espaçamento
- Não esqueça do border de 3px nos cards

---

## 🔍 21. VERIFICAÇÃO FINAL

Antes de considerar a página pronta, verifique:

1. **Fonte**: Montserrat carregada e aplicada
2. **Background**: #FAF8F5 na página
3. **Cards**: Brancos (#FFFFFF), border-radius 28px, padding 32px
4. **Navbar**: Altura logo 40px, padding correto, backdrop-filter
5. **Botões**: Uppercase, cores corretas, border-radius full
6. **Espaçamentos**: 40px no container, 48px entre seções
7. **Tipografia**: Pesos corretos, letter-spacing em uppercase
8. **Cores**: Exatamente as especificadas no design system
9. **Sombras**: Aplicadas conforme especificação
10. **Responsivo**: Mobile breakpoint funcionando

---