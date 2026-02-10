# Padrões para Criação de Ícones SVG

## 📋 Índice
1. [Filosofia e Visão Geral](#filosofia)
2. [Especificações Técnicas](#especificacoes)
3. [Estilos Visuais](#estilos)
4. [Sistema de Tamanhos](#tamanhos)
5. [Categorias de Ícones](#categorias)
6. [Guia de Implementação HTML+CSS+JS](#implementacao)
7. [Exemplos Práticos](#exemplos)
8. [Checklist de Qualidade](#checklist)

---

<a name="filosofia"></a>
## 1. Filosofia e Visão Geral

### Propósito dos Ícones

Os ícones do Beabá do DinDin servem a três objetivos principais:

1. **Navegação Intuitiva**: Guiar o usuário através das seções e ações
2. **Compreensão Rápida**: Reforçar conceitos financeiros visualmente
3. **Engajamento Visual**: Enriquecer a interface com elementos coesos e atrativos

### Princípios de Design

- ✅ **Claro**: Metáforas universalmente reconhecidas
- ✅ **Amigável**: Cantos arredondados e formas suaves
- ✅ **Funcional**: Legível em qualquer tamanho
- ✅ **Consistente**: Grid padronizado e proporções harmoniosas
- ✅ **Acessível**: Herança de cores para temas claro/escuro
- ✅ **Portável**: Renderiza em HTML+CSS+JavaScript puro

---

<a name="especificacoes"></a>
## 2. Especificações Técnicas

### Grid e Viewport

| Especificação | Valor | Uso |
|---------------|-------|-----|
| **Viewport Base** | `24x24px` | Ícones padrão de interface |
| **Viewport Pequeno** | `20x20px` | Ícones em botões e contextos compactos |
| **Grid** | `1px` | Alinhamento de elementos internos |
| **Área Segura** | `2px` de margem | Evita cortes em bordas |

### Atributos SVG Obrigatórios

```html
<svg 
  class="icon"
  viewBox="0 0 24 24"
  fill="none"
  xmlns="http://www.w3.org/2000/svg"
>
  <!-- conteúdo -->
</svg>
```

**Justificativa dos Atributos:**

- `viewBox="0 0 24 24"`: Define área de desenho escalável
- `fill="none"`: Padrão para ícones outline (será sobrescrito se necessário)
- `xmlns="http://www.w3.org/2000/svg"`: Namespace SVG obrigatório
- `class="icon"`: Classe CSS para controle de tamanho e cor

---

<a name="estilos"></a>
## 3. Estilos Visuais

### A. Estilo Outline (Padrão - 90% dos casos)

**Características:**
- Linhas limpas e modernas
- Cantos arredondados
- Peso visual consistente

**Estrutura HTML:**

```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path 
    d="M12 2L2 7l10 5 10-5-10-5z" 
    stroke="currentColor" 
    stroke-width="1.5" 
    stroke-linecap="round" 
    stroke-linejoin="round"
  />
</svg>
```

| Atributo | Valor | Descrição |
|----------|-------|-----------|
| `stroke` | `currentColor` | Herda cor do elemento pai via CSS |
| `stroke-width` | `1.5` ou `2` | Peso da linha (1.5 padrão, 2 para destaque) |
| `stroke-linecap` | `round` | Terminações arredondadas |
| `stroke-linejoin` | `round` | Junções arredondadas |

**Quando Usar:**
- ✅ Ícones de navegação
- ✅ Ícones de conceitos financeiros
- ✅ Ícones de status
- ✅ Maioria dos ícones de interface

### B. Estilo Solid (Seletivo - 10% dos casos)

**Características:**
- Formas totalmente preenchidas
- Maior impacto visual
- Melhor legibilidade em tamanhos pequenos

**Estrutura HTML:**

```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path 
    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" 
    fill="currentColor"
  />
</svg>
```

| Atributo | Valor | Descrição |
|----------|-------|-----------|
| `fill` | `currentColor` | Preenchimento que herda cor do pai via CSS |

**Quando Usar:**
- ✅ Ícones de destaque (medalhas, troféus)
- ✅ Ícones de ações primárias
- ✅ Ícones sociais
- ✅ Ícones que precisam se destacar visualmente

---

<a name="tamanhos"></a>
## 4. Sistema de Tamanhos

### CSS Base (Obrigatório)

```css
/* Tamanhos de ícones */
.icon-xs  { width: 16px; height: 16px; }
.icon-sm  { width: 20px; height: 20px; }
.icon     { width: 24px; height: 24px; } /* Padrão */
.icon-lg  { width: 32px; height: 32px; }
.icon-xl  { width: 48px; height: 48px; }

/* Herança de cor */
.icon {
  color: inherit;
  display: inline-block;
  vertical-align: middle;
}
```

### Uso no HTML

```html
<!-- Extra Small (16px) -->
<svg class="icon-xs" viewBox="0 0 24 24">...</svg>

<!-- Small (20px) - Botões -->
<svg class="icon-sm" viewBox="0 0 24 24">...</svg>

<!-- Medium (24px) - Padrão -->
<svg class="icon" viewBox="0 0 24 24">...</svg>

<!-- Large (32px) -->
<svg class="icon-lg" viewBox="0 0 24 24">...</svg>

<!-- Extra Large (48px) -->
<svg class="icon-xl" viewBox="0 0 24 24">...</svg>
```

### Contextos de Uso

| Tamanho | Contexto | Exemplo HTML |
|---------|----------|--------------|
| **16px** | Inline com texto pequeno | `<span class="text-xs"><svg class="icon-xs">...</svg> Badge</span>` |
| **20px** | Botões, inputs | `<button><svg class="icon-sm">...</svg> Ação</button>` |
| **24px** | Interface padrão | `<a href="#"><svg class="icon">...</svg> Link</a>` |
| **32px** | Headers de seção | `<div class="icon-bg-orange"><svg class="icon-lg">...</svg></div>` |
| **48px** | Ilustrações | `<div class="empty-state"><svg class="icon-xl">...</svg></div>` |

---

<a name="categorias"></a>
## 5. Categorias de Ícones

### 🧭 Navegação e Interface

**Propósito:** Controlar experiência do usuário e guiar navegação

#### Sun Icon (Tema Claro)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5"/>
  <path d="M12 1v6m0 6v6M23 12h-6m-6 0H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
</svg>
```

#### Moon Icon (Tema Escuro)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Chevron Down Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Logout Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  <path d="M16 17l5-5-5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
</svg>
```

#### Pencil Icon (Editar)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

### 💰 Pilares da Educação Financeira

#### Earn Icon (Ganhar)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Spend Icon (Gastar)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="9" cy="21" r="1" fill="currentColor"/>
  <circle cx="20" cy="21" r="1" fill="currentColor"/>
  <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Save Icon (Poupar)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <rect x="1" y="4" width="22" height="16" rx="2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M1 10h22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
</svg>
```

#### Invest Icon (Investir)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M23 6l-9.5 9.5-5-5L1 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M17 6h6v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Donate Icon (Doar)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

### 🎮 Gamificação e Progresso

#### Progress Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Graduation Cap Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M22 10l-10 5-10-5 10-5 10 5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M2 10v7a2 2 0 0 0 1 1.73l9 5.2 9-5.2A2 2 0 0 0 22 17v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Trophy Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M18 4H6v7a6 6 0 0 0 12 0V4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M12 17v5m-4 0h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
</svg>
```

#### Gold Medal Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="15" r="6" fill="currentColor"/>
  <path d="M12 9V2M8 3l4 6M16 3l-4 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
</svg>
```

#### Gamepad Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M6 11h4m-2-2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  <circle cx="15.5" cy="12" r="0.5" fill="currentColor"/>
  <circle cx="18.5" cy="10" r="0.5" fill="currentColor"/>
  <path d="M6 8a6 6 0 0 0-6 6c0 1.5.5 3 1.5 4L3 22h4l1-3h8l1 3h4l1.5-4c1-1 1.5-2.5 1.5-4a6 6 0 0 0-6-6H6z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### Star Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/>
</svg>
```

### ✅ Status e Feedback

#### Check Circle Icon (Sucesso - Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
  <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

#### X Circle Icon (Erro - Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
  <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
</svg>
```

#### Exclamation Triangle Icon (Aviso - Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" fill="currentColor" opacity="0.2"/>
  <path d="M12 9v4m0 4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
</svg>
```

#### Info Circle Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
  <path d="M12 16v-4m0-4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
</svg>
```

### 📱 Contato e Redes Sociais

#### Phone Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" fill="currentColor"/>
</svg>
```

#### Instagram Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <rect x="2" y="2" width="20" height="20" rx="5" stroke="currentColor" stroke-width="1.5"/>
  <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/>
  <circle cx="18" cy="6" r="1" fill="currentColor"/>
</svg>
```

#### YouTube Icon (Solid)
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" fill="currentColor"/>
  <path d="M9.75 15.02l5.75-3.27-5.75-3.27v6.54z" fill="#fff"/>
</svg>
```

#### Email Icon
```html
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
```

---

<a name="implementacao"></a>
## 6. Guia de Implementação HTML+CSS+JS

### 6.1 Estrutura de Arquivos

```
projeto/
├── index.html
├── css/
│   ├── style.css
│   └── icons.css
├── js/
│   ├── main.js
│   └── icons.js
└── assets/
    └── icons/
        ├── earn.svg
        ├── spend.svg
        ├── save.svg
        ├── invest.svg
        └── donate.svg
```

### 6.2 CSS Base (icons.css)

```css
/* ========================================
   SISTEMA DE ÍCONES - BEABÁ DO DINDIN
   ======================================== */

/* Tamanhos padrão */
.icon-xs  { width: 16px; height: 16px; }
.icon-sm  { width: 20px; height: 20px; }
.icon     { width: 24px; height: 24px; } /* Padrão */
.icon-lg  { width: 32px; height: 32px; }
.icon-xl  { width: 48px; height: 48px; }

/* Configuração base */
.icon {
  display: inline-block;
  vertical-align: middle;
  color: inherit;
  flex-shrink: 0;
}

/* Cores de ícones */
.icon-orange { color: #F26522; }
.icon-orange-vibrant { color: #FF7A3D; }
.icon-cyan { color: #29C5C1; }
.icon-yellow { color: #FFD600; }
.icon-purple { color: #7B1FA2; }
.icon-success { color: #00C853; }
.icon-error { color: #EF4444; }
.icon-warning { color: #F59E0B; }
.icon-info { color: #3B82F6; }

/* Fundos de ícones */
.icon-bg-orange {
  background-color: #FFF4ED;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 16px;
  padding: 12px;
}

.icon-bg-cyan {
  background-color: #E0F7F7;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 16px;
  padding: 12px;
}

.icon-bg-purple {
  background-color: rgba(123, 31, 162, 0.1);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 16px;
  padding: 12px;
}

/* Tema escuro */
.dark .icon-bg-orange {
  background-color: rgba(242, 101, 34, 0.15);
}

.dark .icon-bg-cyan {
  background-color: rgba(41, 197, 193, 0.15);
}

.dark .icon-bg-purple {
  background-color: rgba(123, 31, 162, 0.15);
}

/* Estados interativos */
.icon-interactive {
  transition: color 0.2s ease, transform 0.2s ease;
  cursor: pointer;
}

.icon-interactive:hover {
  color: #FF7A3D;
  transform: scale(1.1);
}

.icon-interactive:active {
  transform: scale(0.95);
}

/* Animações */
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.icon-spin {
  animation: spin 1s linear infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.icon-pulse {
  animation: pulse 2s ease-in-out infinite;
}
```

### 6.3 Método 1: SVG Inline (Recomendado)

**Vantagens:**
- ✅ Controle total via CSS
- ✅ Acessibilidade
- ✅ Performance (sem requisições HTTP)
- ✅ Customização em tempo real

**Uso no HTML:**

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beabá do DinDin</title>
    <link rel="stylesheet" href="css/icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Ícone básico -->
    <svg class="icon icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <!-- Ícone em botão -->
    <button class="btn-primary">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Próximo Módulo
    </button>

    <!-- Ícone com fundo -->
    <div class="icon-bg-orange">
        <svg class="icon-lg icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

</body>
</html>
```

### 6.4 Método 2: SVG via JavaScript (Biblioteca)

**Vantagens:**
- ✅ Reutilização de código
- ✅ Gerenciamento centralizado
- ✅ Fácil atualização

**icons.js:**

```javascript
// Biblioteca de ícones SVG
const BeabaIcons = {
  
  // Navegação
  sun: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5"/>
    <path d="M12 1v6m0 6v6M23 12h-6m-6 0H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  </svg>`,
  
  moon: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  chevronDown: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  logout: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
    <path d="M16 17l5-5-5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  </svg>`,
  
  pencil: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  // Pilares financeiros
  earn: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  spend: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="9" cy="21" r="1" fill="currentColor"/>
    <circle cx="20" cy="21" r="1" fill="currentColor"/>
    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  save: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <rect x="1" y="4" width="22" height="16" rx="2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M1 10h22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  </svg>`,
  
  invest: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M23 6l-9.5 9.5-5-5L1 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M17 6h6v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  donate: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  // Status
  checkCircle: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
    <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  xCircle: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
    <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </svg>`,
  
  warning: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" fill="currentColor" opacity="0.2"/>
    <path d="M12 9v4m0 4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </svg>`,
  
  info: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
    <path d="M12 16v-4m0-4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </svg>`,
  
  // Gamificação
  trophy: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M18 4H6v7a6 6 0 0 0 12 0V4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M12 17v5m-4 0h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
  </svg>`,
  
  star: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/>
  </svg>`,
  
  graduation: `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M22 10l-10 5-10-5 10-5 10 5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M2 10v7a2 2 0 0 0 1 1.73l9 5.2 9-5.2A2 2 0 0 0 22 17v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`,
  
  // Helper: Renderizar ícone
  render: function(iconName, options = {}) {
    const icon = this[iconName];
    if (!icon) {
      console.error(`Ícone "${iconName}" não encontrado`);
      return '';
    }
    
    let html = icon;
    
    // Aplicar classes adicionais
    if (options.size) {
      html = html.replace('class="icon"', `class="icon-${options.size}"`);
    }
    
    if (options.color) {
      html = html.replace('class="icon"', `class="icon icon-${options.color}"`);
    }
    
    if (options.className) {
      html = html.replace('class="icon"', `class="icon ${options.className}"`);
    }
    
    return html;
  }
};

// Uso com jQuery (opcional)
if (typeof jQuery !== 'undefined') {
  $.fn.beabaIcon = function(iconName, options) {
    return this.html(BeabaIcons.render(iconName, options));
  };
}
```

**Uso no HTML:**

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beabá do DinDin</title>
    <link rel="stylesheet" href="css/icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Container para ícone -->
    <div id="earnIcon"></div>
    
    <!-- Botão com ícone -->
    <button id="saveBtn">
        <span id="saveIcon"></span>
        Salvar Progresso
    </button>

    <!-- Card com ícone -->
    <div class="card">
        <div class="icon-bg-orange" id="trophyContainer"></div>
        <h4>Conquista Desbloqueada!</h4>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/icons.js"></script>
    <script>
        // Vanilla JavaScript
        document.getElementById('earnIcon').innerHTML = BeabaIcons.render('earn', {
            size: 'lg',
            color: 'orange'
        });
        
        document.getElementById('saveIcon').innerHTML = BeabaIcons.render('save', {
            size: 'sm'
        });
        
        // Com jQuery
        $('#trophyContainer').beabaIcon('trophy', {
            size: 'xl',
            color: 'yellow'
        });
    </script>

</body>
</html>
```

### 6.5 Método 3: SVG via AJAX (Arquivos Externos)

**Vantagens:**
- ✅ Cacheable
- ✅ Separação de concerns
- ✅ Fácil manutenção

**main.js:**

```javascript
// Função para carregar SVG externo
function loadSVG(url, targetElement, options = {}) {
  fetch(url)
    .then(response => response.text())
    .then(svg => {
      const parser = new DOMParser();
      const svgDoc = parser.parseFromString(svg, 'image/svg+xml');
      const svgElement = svgDoc.querySelector('svg');
      
      // Aplicar classes
      if (options.size) {
        svgElement.classList.add(`icon-${options.size}`);
      } else {
        svgElement.classList.add('icon');
      }
      
      if (options.color) {
        svgElement.classList.add(`icon-${options.color}`);
      }
      
      if (options.className) {
        svgElement.classList.add(options.className);
      }
      
      // Inserir no DOM
      targetElement.innerHTML = '';
      targetElement.appendChild(svgElement);
    })
    .catch(error => console.error('Erro ao carregar SVG:', error));
}

// Com jQuery
function loadSVGjQuery(url, selector, options = {}) {
  $.get(url, function(svg) {
    const $svg = $(svg).find('svg');
    
    // Aplicar classes
    if (options.size) {
      $svg.addClass(`icon-${options.size}`);
    } else {
      $svg.addClass('icon');
    }
    
    if (options.color) {
      $svg.addClass(`icon-${options.color}`);
    }
    
    if (options.className) {
      $svg.addClass(options.className);
    }
    
    $(selector).html($svg);
  });
}

// Uso
document.addEventListener('DOMContentLoaded', function() {
  // Vanilla JS
  loadSVG('assets/icons/earn.svg', document.getElementById('earnIcon'), {
    size: 'lg',
    color: 'orange'
  });
  
  // jQuery
  loadSVGjQuery('assets/icons/save.svg', '#saveIcon', {
    size: 'sm'
  });
});
```

---

<a name="exemplos"></a>
## 7. Exemplos Práticos

### 7.1 Botão com Ícone

```html
<!-- Botão Primário -->
<button class="btn-primary">
    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span>Continuar</span>
</button>

<!-- Com JavaScript -->
<button class="btn-primary" id="nextBtn">
    <span class="icon-container"></span>
    <span>Continuar</span>
</button>

<script>
document.querySelector('#nextBtn .icon-container').innerHTML = 
    BeabaIcons.render('chevronDown', { size: 'sm' });
</script>
```

### 7.2 Card de Módulo

```html
<div class="card">
    <!-- Header com ícone -->
    <div class="card-header">
        <div class="icon-bg-orange">
            <svg class="icon-lg icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>
    
    <!-- Conteúdo -->
    <h4>Módulo 1 - Introdução</h4>
    <p>Aprenda os conceitos básicos de educação financeira.</p>
    
    <!-- Status com ícone -->
    <div class="status-badge">
        <svg class="icon-sm icon-success" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
          <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Concluído</span>
    </div>
</div>

<!-- Versão dinâmica com JavaScript -->
<script>
function createModuleCard(module) {
    const card = document.createElement('div');
    card.className = 'card';
    
    card.innerHTML = `
        <div class="card-header">
            <div class="icon-bg-orange">
                ${BeabaIcons.render('graduation', { size: 'lg', color: 'orange' })}
            </div>
        </div>
        <h4>${module.title}</h4>
        <p>${module.description}</p>
        <div class="status-badge">
            ${BeabaIcons.render('checkCircle', { size: 'sm', color: 'success' })}
            <span>${module.status}</span>
        </div>
    `;
    
    return card;
}

// Uso
const module = {
    title: 'Módulo 1 - Introdução',
    description: 'Aprenda os conceitos básicos de educação financeira.',
    status: 'Concluído'
};

document.getElementById('moduleContainer').appendChild(createModuleCard(module));
</script>
```

### 7.3 Toast de Notificação

```html
<!-- HTML Estrutural -->
<div id="toastContainer" class="toast-container"></div>

<!-- CSS -->
<style>
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.toast {
    background: #fff;
    border-radius: 16px;
    padding: 16px;
    box-shadow: 0 15px 40px -5px rgba(242, 101, 34, 0.4);
    display: flex;
    align-items: start;
    gap: 12px;
    min-width: 320px;
    max-width: 400px;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toast-icon-wrapper {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.toast-success .toast-icon-wrapper {
    background-color: rgba(0, 200, 83, 0.1);
}

.toast-error .toast-icon-wrapper {
    background-color: rgba(239, 68, 68, 0.1);
}

.toast-warning .toast-icon-wrapper {
    background-color: rgba(245, 158, 11, 0.1);
}

.toast-info .toast-icon-wrapper {
    background-color: rgba(59, 130, 246, 0.1);
}

.toast-content {
    flex: 1;
}

.toast-title {
    font-size: 14px;
    font-weight: 700;
    color: #1A202C;
    margin-bottom: 4px;
}

.toast-message {
    font-size: 14px;
    color: #4B5563;
}

.toast-close {
    background: none;
    border: none;
    color: #9CA3AF;
    cursor: pointer;
    padding: 0;
    width: 20px;
    height: 20px;
}

.toast-close:hover {
    color: #4B5563;
}
</style>

<!-- JavaScript -->
<script>
const Toast = {
    container: null,
    
    init: function() {
        this.container = document.getElementById('toastContainer');
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.id = 'toastContainer';
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        }
    },
    
    show: function(type, title, message, duration = 5000) {
        if (!this.container) this.init();
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icons = {
            success: BeabaIcons.checkCircle,
            error: BeabaIcons.xCircle,
            warning: BeabaIcons.warning,
            info: BeabaIcons.info
        };
        
        const colors = {
            success: 'success',
            error: 'error',
            warning: 'warning',
            info: 'info'
        };
        
        toast.innerHTML = `
            <div class="toast-icon-wrapper">
                ${BeabaIcons.render(type === 'success' ? 'checkCircle' : 
                                   type === 'error' ? 'xCircle' : 
                                   type === 'warning' ? 'warning' : 'info', 
                                   { color: colors[type] })}
            </div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close" aria-label="Fechar">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        `;
        
        this.container.appendChild(toast);
        
        // Botão fechar
        toast.querySelector('.toast-close').addEventListener('click', () => {
            this.remove(toast);
        });
        
        // Auto-remove
        if (duration > 0) {
            setTimeout(() => {
                this.remove(toast);
            }, duration);
        }
        
        return toast;
    },
    
    remove: function(toast) {
        toast.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    },
    
    success: function(title, message, duration) {
        return this.show('success', title, message, duration);
    },
    
    error: function(title, message, duration) {
        return this.show('error', title, message, duration);
    },
    
    warning: function(title, message, duration) {
        return this.show('warning', title, message, duration);
    },
    
    info: function(title, message, duration) {
        return this.show('info', title, message, duration);
    }
};

// CSS para animação de saída
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Uso
Toast.success('Sucesso!', 'Suas alterações foram salvas.');
Toast.error('Erro!', 'Não foi possível processar sua solicitação.');
Toast.warning('Atenção!', 'Você tem ações pendentes.');
Toast.info('Informação', 'Novo conteúdo disponível no módulo 3.');
</script>
```

### 7.4 Dropdown Menu

```html
<!-- HTML -->
<div class="dropdown" id="userMenu">
    <button class="dropdown-toggle" id="userMenuBtn">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
          <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.5"/>
          <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <span>Minha Conta</span>
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
    
    <div class="dropdown-menu" id="userMenuDropdown">
        <a href="#" class="dropdown-item">
            <svg class="icon-sm icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Editar Perfil</span>
        </a>
        
        <a href="#" class="dropdown-item">
            <svg class="icon-sm icon-cyan" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
              <path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span>Configurações</span>
        </a>
        
        <div class="dropdown-divider"></div>
        
        <a href="#" class="dropdown-item dropdown-item-danger">
            <svg class="icon-sm icon-error" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M16 17l5-5-5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span>Sair</span>
        </a>
    </div>
</div>

<!-- CSS -->
<style>
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    background: #fff;
    border: 2px solid #E5E7EB;
    border-radius: 12px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 700;
    color: #1A202C;
    transition: border-color 0.2s;
}

.dropdown-toggle:hover {
    border-color: #F26522;
}

.dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 200px;
    background: #fff;
    border: 1px solid #E5E7EB;
    border-radius: 16px;
    box-shadow: 0 15px 40px -5px rgba(242, 101, 34, 0.4);
    padding: 8px 0;
    display: none;
    z-index: 1000;
}

.dropdown-menu.show {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: #1A202C;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    transition: background-color 0.2s;
}

.dropdown-item:hover {
    background-color: #F3F4F6;
}

.dropdown-item-danger:hover {
    background-color: rgba(239, 68, 68, 0.1);
}

.dropdown-divider {
    height: 1px;
    background-color: #E5E7EB;
    margin: 8px 0;
}
</style>

<!-- JavaScript -->
<script>
// Vanilla JS
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('userMenuBtn');
    const menu = document.getElementById('userMenuDropdown');
    
    toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        menu.classList.toggle('show');
    });
    
    // Fechar ao clicar fora
    document.addEventListener('click', function() {
        menu.classList.remove('show');
    });
    
    // Impedir fechamento ao clicar no menu
    menu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});

// Com jQuery
$(document).ready(function() {
    $('#userMenuBtn').on('click', function(e) {
        e.stopPropagation();
        $('#userMenuDropdown').toggleClass('show');
    });
    
    $(document).on('click', function() {
        $('#userMenuDropdown').removeClass('show');
    });
    
    $('#userMenuDropdown').on('click', function(e) {
        e.stopPropagation();
    });
});
</script>
```

### 7.5 Loading States

```html
<!-- Botão com Loading -->
<button class="btn-primary" id="saveButton">
    <span class="btn-icon"></span>
    <span class="btn-text">Salvar</span>
</button>

<!-- CSS -->
<style>
.btn-loading {
    pointer-events: none;
    opacity: 0.7;
}

.btn-loading .btn-icon svg {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>

<!-- JavaScript -->
<script>
// Spinner SVG
const spinnerSVG = `
<svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
  <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
</svg>
`;

// Ícone de salvar
const saveIconSVG = `
<svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M17 21v-8H7v8M7 3v5h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
`;

// Função para alternar loading
function toggleButtonLoading(button, isLoading) {
    const iconContainer = button.querySelector('.btn-icon');
    const textContainer = button.querySelector('.btn-text');
    
    if (isLoading) {
        button.classList.add('btn-loading');
        iconContainer.innerHTML = spinnerSVG;
        textContainer.textContent = 'Salvando...';
    } else {
        button.classList.remove('btn-loading');
        iconContainer.innerHTML = saveIconSVG;
        textContainer.textContent = 'Salvar';
    }
}

// Uso
const saveBtn = document.getElementById('saveButton');
saveBtn.querySelector('.btn-icon').innerHTML = saveIconSVG;

saveBtn.addEventListener('click', function() {
    toggleButtonLoading(this, true);
    
    // Simular operação assíncrona
    setTimeout(() => {
        toggleButtonLoading(this, false);
        Toast.success('Sucesso!', 'Dados salvos com sucesso.');
    }, 2000);
});

// Versão jQuery
function toggleButtonLoadingJQuery($button, isLoading) {
    const $icon = $button.find('.btn-icon');
    const $text = $button.find('.btn-text');
    
    if (isLoading) {
        $button.addClass('btn-loading');
        $icon.html(spinnerSVG);
        $text.text('Salvando...');
    } else {
        $button.removeClass('btn-loading');
        $icon.html(saveIconSVG);
        $text.text('Salvar');
    }
}

$('#saveButton').on('click', function() {
    const $btn = $(this);
    toggleButtonLoadingJQuery($btn, true);
    
    setTimeout(() => {
        toggleButtonLoadingJQuery($btn, false);
        Toast.success('Sucesso!', 'Dados salvos com sucesso.');
    }, 2000);
});
</script>
```

### 7.6 Progress Indicator

```html
<!-- HTML -->
<div class="progress-card">
    <div class="progress-header">
        <div class="icon-bg-orange">
            <svg class="icon-lg icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22 10l-10 5-10-5 10-5 10 5z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2 10v7a2 2 0 0 0 1 1.73l9 5.2 9-5.2A2 2 0 0 0 22 17v-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="progress-info">
            <h4>Progresso do Módulo</h4>
            <p class="progress-percentage">75%</p>
        </div>
    </div>
    
    <div class="progress-bar">
        <div class="progress-fill" style="width: 75%"></div>
    </div>
    
    <div class="progress-stats">
        <div class="stat-item">
            <svg class="icon-sm icon-success" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
              <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>3 de 4 aulas</span>
        </div>
        
        <div class="stat-item">
            <svg class="icon-sm icon-yellow" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/>
            </svg>
            <span>450 DinDins ganhos</span>
        </div>
    </div>
</div>

<!-- CSS -->
<style>
.progress-card {
    background: #FFFEF5;
    border-radius: 32px;
    padding: 32px;
    box-shadow: 0 15px 40px -5px rgba(242, 101, 34, 0.4);
}

.progress-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}

.progress-info {
    flex: 1;
}

.progress-info h4 {
    font-size: 20px;
    font-weight: 900;
    color: #1A202C;
    margin-bottom: 4px;
}

.progress-percentage {
    font-size: 16px;
    font-weight: 700;
    color: #F26522;
}

.progress-bar {
    width: 100%;
    height: 12px;
    background: #E5E7EB;
    border-radius: 9999px;
    overflow: hidden;
    margin-bottom: 24px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #F26522 0%, #FF7A3D 100%);
    border-radius: 9999px;
    transition: width 0.5s ease;
}

.progress-stats {
    display: flex;
    gap: 24px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 700;
    color: #4B5563;
}
</style>

<!-- JavaScript para atualizar progresso -->
<script>
function updateProgress(percentage) {
    const fill = document.querySelector('.progress-fill');
    const percentageText = document.querySelector('.progress-percentage');
    
    fill.style.width = percentage + '%';
    percentageText.textContent = percentage + '%';
}

// Com animação
function animateProgress(targetPercentage, duration = 1000) {
    const fill = document.querySelector('.progress-fill');
    const percentageText = document.querySelector('.progress-percentage');
    const startPercentage = parseInt(fill.style.width) || 0;
    const startTime = Date.now();
    
    function update() {
        const elapsed = Date.now() - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const currentPercentage = startPercentage + (targetPercentage - startPercentage) * progress;
        
        fill.style.width = currentPercentage + '%';
        percentageText.textContent = Math.round(currentPercentage) + '%';
        
        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }
    
    requestAnimationFrame(update);
}

// Uso
animateProgress(75);

// jQuery
$.fn.updateProgress = function(percentage, animate = true) {
    const $fill = this.find('.progress-fill');
    const $percentage = this.find('.progress-percentage');
    
    if (animate) {
        $fill.animate({ width: percentage + '%' }, 1000);
        $({ counter: parseInt($percentage.text()) || 0 }).animate(
            { counter: percentage },
            {
                duration: 1000,
                step: function() {
                    $percentage.text(Math.round(this.counter) + '%');
                }
            }
        );
    } else {
        $fill.css('width', percentage + '%');
        $percentage.text(percentage + '%');
    }
    
    return this;
};

// Uso jQuery
$('.progress-card').updateProgress(75);
</script>
```

### 7.7 Modal com Ícones

```html
<!-- HTML -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <div class="icon-bg-orange">
                <svg class="icon-xl icon-warning" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" fill="currentColor" opacity="0.2"/>
                  <path d="M12 9v4m0 4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <button class="modal-close" aria-label="Fechar">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        
        <div class="modal-body">
            <h3>Confirmar Ação</h3>
            <p>Tem certeza que deseja realizar esta ação? Esta operação não pode ser desfeita.</p>
        </div>
        
        <div class="modal-footer">
            <button class="btn-secondary" id="cancelBtn">
                Cancelar
            </button>
            <button class="btn-primary" id="confirmBtn">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
                  <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Confirmar
            </button>
        </div>
    </div>
</div>

<!-- CSS -->
<style>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 16px;
}

.modal-overlay.show {
    display: flex;
}

.modal {
    background: #FFFEF5;
    border-radius: 32px;
    padding: 32px;
    max-width: 500px;
    width: 100%;
    box-shadow: 0 15px 40px -5px rgba(242, 101, 34, 0.4);
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.modal-close {
    background: none;
    border: none;
    color: #9CA3AF;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: all 0.2s;
}

.modal-close:hover {
    background: #F3F4F6;
    color: #4B5563;
}

.modal-body {
    margin-bottom: 24px;
}

.modal-body h3 {
    font-size: 24px;
    font-weight: 900;
    color: #1A202C;
    margin-bottom: 12px;
}

.modal-body p {
    font-size: 16px;
    color: #4B5563;
    line-height: 1.6;
}

.modal-footer {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
}
</style>

<!-- JavaScript -->
<script>
const Modal = {
    show: function(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    },
    
    hide: function(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('show');
        document.body.style.overflow = '';
    },
    
    init: function() {
        // Fechar ao clicar no overlay
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                    document.body.style.overflow = '';
                }
            });
        });
        
        // Fechar ao clicar no botão close
        document.querySelectorAll('.modal-close').forEach(btn => {
            btn.addEventListener('click', function() {
                const modal = this.closest('.modal-overlay');
                modal.classList.remove('show');
                document.body.style.overflow = '';
            });
        });
        
        // Fechar com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.show').forEach(modal => {
                    modal.classList.remove('show');
                    document.body.style.overflow = '';
                });
            }
        });
    }
};

// Inicializar
Modal.init();

// Uso
document.getElementById('cancelBtn').addEventListener('click', function() {
    Modal.hide('confirmModal');
});

document.getElementById('confirmBtn').addEventListener('click', function() {
    // Ação confirmada
    Modal.hide('confirmModal');
    Toast.success('Confirmado!', 'Ação realizada com sucesso.');
});

// jQuery
$.fn.showModal = function() {
    this.addClass('show');
    $('body').css('overflow', 'hidden');
    return this;
};

$.fn.hideModal = function() {
    this.removeClass('show');
    $('body').css('overflow', '');
    return this;
};

// Uso jQuery
$('#confirmModal').showModal();
$('#confirmModal').hideModal();
</script>
```

---

<a name="checklist"></a>
## 8. Checklist de Qualidade

### ✅ Estrutura SVG

- [ ] `viewBox="0 0 24 24"` ou `"0 0 20 20"` definido
- [ ] `fill="none"` para ícones outline
- [ ] `xmlns="http://www.w3.org/2000/svg"` presente
- [ ] Classe CSS aplicada (`class="icon"`)
- [ ] Viewport alinhado ao grid (24x24 ou 20x20)

### ✅ Atributos de Linha (Outline)

- [ ] `stroke="currentColor"` para herdar cor via CSS
- [ ] `stroke-width="1.5"` (padrão) ou `"2"` (destaque)
- [ ] `stroke-linecap="round"` aplicado
- [ ] `stroke-linejoin="round"` aplicado

### ✅ Atributos de Preenchimento (Solid)

- [ ] `fill="currentColor"` para herdar cor via CSS
- [ ] Sem atributos `stroke` desnecessários

### ✅ Acessibilidade

- [ ] `aria-hidden="true"` para ícones decorativos
- [ ] `aria-label` em botões que contêm apenas ícone
- [ ] Cores com contraste WCAG AA (mínimo 4.5:1)
- [ ] Ícones informativos têm texto alternativo

### ✅ CSS e Classes

- [ ] Classes de tamanho aplicadas corretamente
- [ ] Classes de cor usadas quando necessário
- [ ] Transições suaves implementadas
- [ ] Estados hover/focus/active definidos

### ✅ JavaScript

- [ ] Ícones renderizam corretamente em HTML puro
- [ ] Biblioteca de ícones centralizada (se aplicável)
- [ ] Event listeners funcionando
- [ ] Compatibilidade com jQuery (se usado no projeto)

### ✅ Performance

- [ ] SVG inline para ícones frequentes (evita HTTP requests)
- [ ] Código SVG otimizado (sem elementos desnecessários)
- [ ] Paths simplificados
- [ ] Tamanho de arquivo < 1KB por ícone

### ✅ Responsividade

- [ ] Ícones escaláveis sem perda de qualidade
- [ ] Legível em todos os tamanhos (16px - 48px)
- [ ] Proporções mantidas em diferentes viewports
- [ ] Testes em mobile, tablet e desktop

### ✅ Consistência

- [ ] Estilo alinhado com biblioteca (outline ou solid)
- [ ] Peso visual similar a outros ícones
- [ ] Metáfora clara e universal
- [ ] Segue paleta de cores do Design System

### ✅ Tema Escuro

- [ ] Ícones visíveis em fundo escuro
- [ ] Cores ajustadas para tema dark
- [ ] Fundos de ícones com opacidade adequada
- [ ] Contraste mantido em ambos os temas

---

## 📚 Recursos e Bibliotecas

### Bibliotecas de Ícones Recomendadas

**Para importar ícones prontos (sempre converter para HTML+CSS+JS):**

1. **Lucide Icons** (https://lucide.dev/)
   - Estilo outline moderno
   - Totalmente gratuito
   - SVG otimizados
   - Compatível com nosso padrão

2. **Heroicons** (https://heroicons.com/)
   - Outline e Solid
   - By Tailwind CSS
   - Alta qualidade
   - MIT License

3. **Feather Icons** (https://feathericons.com/)
   - Minimalista
   - Stroke consistente
   - Fácil customização

### Ferramentas de Otimização

1. **SVGOMG** (https://jakearchibald.github.io/svgomg/)
   - Interface visual
   - Otimização em tempo real
   - Reduz tamanho de arquivo

2. **SVG Path Editor** (https://yqnn.github.io/svg-path-editor/)
   - Editar paths manualmente
   - Visualização ao vivo
   - Copiar código otimizado

3. **Figma** (Plugin: SVGO Compressor)
   - Exportar SVG otimizado
   - Remover código desnecessário
   - Manter qualidade visual

### Conversão de Bibliotecas para HTML

**Exemplo: Converter Lucide Icon para nosso padrão**

```javascript
// 1. Copiar SVG da biblioteca Lucide
// Original:
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet">
  <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/>
  <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/>
  <path d="M18 12a2 2 0 0 1 0 4h-4v-4h4z"/>
</svg>

// 2. Adaptar para nosso padrão:
<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3 5v14a2 2 0 0 0 2 2h16v-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M18 12a2 2 0 0 1 0 4h-4v-4h4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

// 3. Adicionar à biblioteca BeabaIcons
BeabaIcons.wallet = `<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M3 5v14a2 2 0 0 0 2 2h16v-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M18 12a2 2 0 0 1 0 4h-4v-4h4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`;
```

---

## 🎯 Resumo Final

### Princípios Fundamentais

1. **Sempre HTML+CSS+JS Puro**
   - Ícones devem renderizar sem frameworks
   - Compatibilidade universal garantida
   - jQuery opcional, não obrigatório

2. **SVG Inline Preferencial**
   - Controle total via CSS
   - Performance otimizada
   - Sem requisições HTTP extras

3. **Biblioteca Centralizada**
   - Arquivo `icons.js` com todos os ícones
   - Função `render()` para customização
   - Reutilização de código

4. **Acessibilidade Sempre**
   - `aria-hidden` para decorativos
   - `aria-label` para informativos
   - Contraste WCAG AA mínimo

5. **Consistência Visual**
   - Grid 24x24 (ou 20x20)
   - `stroke-width: 1.5` padrão
   - `currentColor` para herança de cor

### Template Básico Completo

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beabá do DinDin - Sistema de Ícones</title>
    <link rel="stylesheet" href="css/icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Ícone Inline -->
    <svg class="icon icon-orange" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="..." stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <!-- Via JavaScript -->
    <div id="iconContainer"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/icons.js"></script>
    <script>
        // Renderizar ícone
        document.getElementById('iconContainer').innerHTML = 
            BeabaIcons.render('earn', { size: 'lg', color: 'orange' });
    </script>

</body>
</html>
```

---

**Versão:** 1.0  
**Última Atualização:** Fevereiro 2026  
**Plataforma:** Beabá do DinDin  
**Stack:** HTML + CSS + JavaScript (Vanilla/jQuery)