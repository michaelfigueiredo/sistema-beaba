# Dashboard - Painel Principal da Aplicação

**Status:** Documentado | **Versão:** 2.0 | **Data:** 03/02/2026

---

## 📋 Sumário Executivo

O Dashboard é a página principal da aplicação **Beabá do DinDin**, que funciona como painel centralizador de progresso educacional. Ele exibe em tempo real:

- **Carteira Digital:** Saldo em moeda virtual (D$)
- **Progresso Geral:** Percentual de conclusão de módulos
- **Módulos de Aprendizado:** Grid de módulos com status (Finalizado/Disponível/Bloqueado)
- **Avisos Institucionais:** Mural de comunicados e notícias
- **Perfil do Usuário:** Dados do responsável/guardião autenticado

**Público-alvo:** Responsáveis de alunos (Guardiões)
**Rota:** `/app/dashboard`
**Controller:** `Source\Controllers\App\App`
**Template:** `themes/inshock-app/dashboard.php`

---

## 🏗️ Arquitetura Técnica

### Fluxo de Requisição

```
GET /app/dashboard
    ↓
App Controller::index()
    ↓
Autenticação: ModelAuth::user()
    ↓
Buscar Guardião: ModelGuardian::findByEmail()
    ↓
Buscar Aluno(s): ModelStudent::findByGuardian()
    ↓
Carregar Templates: Plates Engine
    ↓
Renderizar: inshock-app/dashboard.php
```

### Componentes Arquiteturais

| Camada | Componente | Responsabilidade |
|--------|-----------|-----------------|
| **Presentation** | `dashboard.php` (Plates) | Renderização HTML + CSS/JS |
| **Controller** | `App::index()` | Orquestração de dados |
| **Models** | `ModelAuth`, `ModelGuardian`, `ModelStudent` | Acesso a dados |
| **Core** | `View`, `Session`, `Connect` | Suporte e conexão BD |

---

## 🔐 Autenticação e Autorização

### Fluxo de Segurança

```php
// source/Controllers/App/App.php - Constructor
if (!$this->user = ModelAuth::user()) {
    redirect("/app/login");  // Sem autenticação
    exit();
}

if ($this->user->role != ModelUser::$ROLE_RESPONSAVEL) {
    $this->message->error("Acesso negado")->flash();
    redirect("/app/sair");   // Apenas responsáveis
    exit();
}

// Buscar dados do responsável
$this->guardian = (new ModelGuardian())->findByEmail($this->user->email);

if (empty($this->guardian)) {
    $this->message->error("Responsável não encontrado")->flash();
    redirect("/app/sair");   // Responsável inválido
}
```

**Requisitos de Acesso:**
- ✅ Usuário autenticado (sessão ativa)
- ✅ Role = `ModelUser::$ROLE_RESPONSAVEL` (Responsável/Guardião)
- ✅ Responsável encontrado no banco de dados
- ✅ Email corresponde ao responsável

---

## 📊 Modelo de Dados

### Estrutura de Entidades

#### User (Usuário Autenticado)
```
User {
    id: int,
    email: string,
    name: string,
    role: enum (ROLE_RESPONSAVEL, ...),
    created_at: timestamp,
    updated_at: timestamp
}
```

#### Guardian (Responsável/Guardião)
```
Guardian {
    id: int,
    user_id: int (FK),
    email: string,
    name: string,
    phone: string,
    profile_image: string,
    created_at: timestamp
}
```

#### Student (Aluno)
```
Student {
    id: int,
    guardian_id: int (FK),
    name: string,
    enrollment_date: date,
    created_at: timestamp
}
```

#### Module (Módulo de Aprendizado)
```
Module {
    id: int,
    title: string,
    description: text,
    order: int,
    reward: decimal (moeda D$),
    status: enum (completed, in_progress, available, locked),
    created_at: timestamp
}
```

#### LessonCompletion (Progresso do Aluno)
```
LessonCompletion {
    id: int,
    student_id: int (FK),
    lesson_id: int (FK),
    module_id: int (FK),
    completed_at: timestamp,
    reward_earned: decimal
}
```

#### Wallet (Carteira Digital)
```
Wallet {
    id: int,
    student_id: int (FK),
    balance: decimal,
    currency: string ('D$'),
    last_update: timestamp
}
```

#### Announcement (Avisos)
```
Announcement {
    id: int,
    title: string,
    content: text,
    published_date: date,
    category: string,
    created_at: timestamp
}
```

---

## 🎨 Componentes UI

### 1. Header (Cabeçalho Global)

**Localização:** Topo fixo (sticky)
**Elementos:**
- Logo + Nome da Plataforma (Beabá do DinDin)
- Navegação principal (Educação Financeira, Como Funciona, Ranking)
- Toggleador de Tema (Light/Dark)
- Nome do Usuário
- Avatar com iniciais

**Estilos:**
- Fundo com blur e transparência
- Altura: 72px (py-6)
- Border inferior em laranja claro
- Responsivo: Menu oculto em mobile

### 2. Welcome Section (Boas-vindas)

**Conteúdo:** "Olá, [Nome do Usuário]!"
**Tipografia:** Heading 4 (text-5xl) com destaque em laranja
**Espaçamento:** mb-12

### 3. Status Cards (4 Cards)

Exibem 4 indicadores principais em grid responsivo.

#### Card 3.1 - Carteira Digital (Wallet)
```
┌─────────────────────────────┐
│ 💰 CARTEIRA DIGITAL         │
│                             │
│ D$ 976,95                   │
│                             │
│ Ganhe DinDins(D$) assistindo│
│ as aulas e realizando provas│
└─────────────────────────────┘

Estilo: Gradiente laranja (brand-orange → brand-orange-vibrant)
Cor texto: Branco
Tamanho: Responsivo (1/1 mobile, 1/2 tablet, 1/4 desktop)
```

#### Card 3.2 - Progresso Geral
```
┌─────────────────────────────┐
│ 📊 Progresso Geral          │
│                             │
│ 80% de conclusão            │
│                             │
│ Você completou 80% dos      │
│ módulos. Continue avançando!│
└─────────────────────────────┘

Estilo: Fundo amarelo claro (beaba-yellow-light)
Ícone: Ícone com fundo laranja
```

#### Card 3.3 - Jogos
```
┌─────────────────────────────┐
│ 🎮 Jogos                    │
│                             │
│ 2/5 disponíveis             │
│                             │
│ Aprenda enquanto se diverte!│
└─────────────────────────────┘

Estilo: Fundo amarelo claro (beaba-yellow-light)
Ícone: Ícone com fundo ciano (brand-cyan-light)
```

#### Card 3.4 - Área dos Pais
```
┌─────────────────────────────┐
│ 👨‍👩‍👧 Área dos Pais         │
│                             │
│ 1/5 disponíveis             │
│                             │
│ Conteúdo para responsáveis! │
└─────────────────────────────┘

Estilo: Fundo amarelo claro (beaba-yellow-light)
Ícone: Ícone com fundo roxo (beaba-purple-light)
```

### 4. Learning Modules Grid (Seção Principal)

**Layout:** Grid 2 colunas (desktop), 1 coluna (mobile)
**Espaçamento:** gap-8, mb-18
**Número de cards:** 6 (4 completados + 1 disponível + 1 bloqueado)

#### Module Card States

**Estado: FINALIZADO**
```
┌──────────────────────────────┐
│ ✓ MÓDULO 1 - FINALIZADO      │
│ Introdução                   │
│                              │
│ ✅ PARABÉNS!                │
│                              │
│ ┌────────────────────────┐  │
│ │ VOCÊ GANHOU            │  │
│ │ 💰 D$ 500              │  │
│ └────────────────────────┘  │
│                              │
│ [REVISAR CONTEÚDO] ← Ciano  │
└──────────────────────────────┘

Cores:
- Fundo: beaba-yellow-light (light) / gray-800 (dark)
- Borda: Laranja ao passar (hover)
- Botão: brand-cyan

Dados Exibidos:
- ID/Número do módulo
- Título do módulo
- Status: "PARABÉNS!"
- Recompensa em D$
- Ação: Revisar Conteúdo
```

**Estado: DISPONÍVEL**
```
┌──────────────────────────────┐
│ ▶️ MÓDULO 5 - DISPONÍVEL      │
│ Módulo Teste                 │
│                              │
│ ┌────────────────────────┐  │
│ │ RECOMPENSA             │  │
│ │ 💰 D$ 542              │  │
│ └────────────────────────┘  │
│                              │
│ [INICIAR MÓDULO] ← Ciano    │
└──────────────────────────────┘

Ação: Iniciar o módulo (play button)
Comportamento: Pode ser clicado livremente
```

**Estado: BLOQUEADO**
```
┌──────────────────────────────┐
│ 🔒 MÓDULO 6 - BLOQUEADO      │
│ Investimentos para o Futuro  │
│                              │
│ ┌────────────────────────┐  │
│ │ RECOMPENSA             │  │
│ │ 💰 D$ 350              │  │
│ │ (desativado)           │  │
│ └────────────────────────┘  │
│                              │
│ [BLOQUEADO] ← Cinza desativado
└──────────────────────────────┘

Propriedades:
- opacity-60
- Botão disabled (cursor-not-allowed)
- Sem interatividade
```

### 5. Sidebar - Avisos Importantes

**Localização:** Coluna direita (desktop), abaixo (mobile)
**Posição:** sticky (desktop)
**Conteúdo:** Lista de avisos institucionais

```
┌──────────────────────────────┐
│ Avisos Importantes           │
│ Última atualização: 07/10... │
├──────────────────────────────┤
│ • Bem-vindos ao novo ano...  │
├──────────────────────────────┤
│ • Horário de funcionamento.. │
├──────────────────────────────┤
│ • Uniforme escolar.......... │
├──────────────────────────────┤
│ • Biblioteca................ │
└──────────────────────────────┘
```

**Estilo:**
- Fundo: beaba-yellow-light (light) / gray-800 (dark)
- Borda entre itens: brand-orange/10 (light) / gray-700 (dark)
- Fonte: Pequena, cinzenta

### 6. Footer (Rodapé)

**Localização:** Base da página
**Cor de fundo:** beaba-charcoal (preto/carvão)
**Texto:** Branco

**Seções:**
1. **Brand & Descrição**
   - Logo + Nome
   - Slogan: "Preparando a geração de hoje para conquistar os sonhos de amanhã"

2. **Fale Conosco**
   - Telefone: (11) 92152-3222
   - Instagram: @beaba_do_dindin
   - YouTube: @beabadodindin
   - Email: contato@beabadodindin.com.br

3. **Links Rápidos**
   - Dashboard
   - Módulos
   - Como Funciona
   - Meu Perfil

4. **Copyright**
   - © 2026 Beabá do DinDin

---

## 🎨 Design System

### Paleta de Cores

| Nome | Hex | Uso |
|------|-----|-----|
| **brand-orange** | #F26522 | Elemento principal, botões |
| **brand-orange-vibrant** | #FF7A3D | Hover, gradientes |
| **brand-orange-deep** | #D44D0E | Sombras, profundidade |
| **brand-orange-light** | #FFF4ED | Fundo de cards, seções |
| **brand-cyan** | #29C5C1 | Botões secundários |
| **brand-cyan-dark** | #1A9B98 | Hover buttons |
| **brand-cyan-light** | #E0F7F7 | Fundo de ícones |
| **beaba-yellow** | #FFD600 | Destaques |
| **beaba-charcoal** | #1A202C | Texto, footer |
| **beaba-success** | #00C853 | Status concluído |
| **beaba-purple** | #7B1FA2 | Categoria "Pais" |

### Tipografia

- **Font:** Nunito Sans
- **Font weights:** 400 (normal), 700 (bold), 800, 900 (black)
- **H1:** text-5xl font-black
- **H2:** text-3xl font-black
- **H3:** text-xl font-black
- **Corpo:** text-sm font-normal

### Espaçamento

- **Gap padrão:** 8px (gap-8)
- **Padding cards:** p-8 (32px)
- **Margin vertical:** mb-12, mb-18, py-12
- **Border radius:** rounded-super-xl (32px), rounded-card (24px), rounded-2xl (16px)

### Sombras

- **Card shadow:** shadow-vibrant-orange
- **Hover:** hover:shadow-2xl transition-shadow

---

## 🔄 Estados e Transições

### 1. Estado de Carregamento

**Trigger:** Click em qualquer botão
**Comportamento:**
- Ícone de carregamento giratório (SVG animado)
- Texto "CARREGANDO..."
- Duração: 1.5s
- pointer-events: none (desabilita múltiplos cliques)

```javascript
// Simular carregamento
setTimeout(() => {
    this.innerHTML = originalHTML;
    this.style.pointerEvents = 'auto';
}, 1500);
```

### 2. Tema Claro/Escuro

**Seletor CSS:** `.dark` na tag `<html>`
**Storage:** localStorage.getItem('theme')
**Cores alternativas:**
- Fundo: FFF4ED → 1A202C
- Texto: 1A202C → gray-300
- Cards: beaba-yellow-light → gray-800

### 3. Hover States

**Cards de módulos:**
```css
.group-hover:border-2 border-brand-orange-vibrant
.group-hover:text-brand-orange-vibrant
.transition-all duration-200
```

**Botões:**
```css
hover:bg-brand-cyan-dark
transition-colors duration-200
```

---

## 📱 Responsividade

| Breakpoint | Comportamento |
|-----------|----------------|
| **Mobile** | 1 coluna, menu oculto, sidebar abaixo |
| **Tablet** | 2 colunas módulos, menu parcial |
| **Desktop** | 4 colunas status, 2 colunas módulos, sidebar sticky |

**Classes Tailwind:**
```
md:hidden          // Oculta em tablet+
hidden md:flex     // Mostra apenas em tablet+
lg:col-span-2      // 2 colunas em desktop
lg:sticky          // Sticky em desktop
```

---

## 🔗 Endpoints e Rotas

| Rota | Método | Função |
|------|--------|--------|
| `/app/dashboard` | GET | Exibir dashboard |
| `/app/sair` | GET/POST | Logout |
| `/app/login` | GET/POST | Login |
| `/app/modulos/{id}` | GET | Detalhes módulo (inferido) |
| `/app/perfil` | GET | Editar perfil |

---

## 🔌 Integração com Backend

### Controller: `App`

**Arquivo:** `source/Controllers/App/App.php`

```php
namespace Source\Controllers\App;

class App extends Controller {
    public $admin_access = null;
    public $student = null;
    public $school = null;
    public $guardian = null;

    public function __construct($theme) {
        parent::__construct(__DIR__ . "/../../../themes/" . $theme . "/");

        // Autenticação
        if (!$this->user = ModelAuth::user()) {
            redirect("/app/login");
        }

        // Validar responsável
        if ($this->user->role != ModelUser::$ROLE_RESPONSAVEL) {
            $this->message->error("Acesso negado")->flash();
            redirect("/app/sair");
        }

        // Buscar dados
        $this->guardian = (new ModelGuardian())->findByEmail($this->user->email);
        $this->student = (new ModelStudent())->findByGuardian($this->guardian);
    }
}
```

### Models Utilizados

1. **ModelAuth** - Sessão do usuário
   - `ModelAuth::user()` - Retorna usuário autenticado

2. **ModelGuardian** - Dados do responsável
   - `findByEmail($email)` - Busca guardião por email

3. **ModelStudent** - Dados do aluno
   - `findByGuardian($guardian)` - Busca aluno(s) do guardião

4. **ModelUser** - Usuário do sistema
   - `$ROLE_RESPONSAVEL` - Constante de role

---

## 📊 Dados de Exemplo

### Dashboard Data Structure

```json
{
  "user": {
    "id": 1,
    "name": "Michael Campos",
    "email": "michael@example.com",
    "role": "ROLE_RESPONSAVEL"
  },
  "guardian": {
    "id": 1,
    "user_id": 1,
    "name": "Michael Campos",
    "email": "michael@example.com"
  },
  "student": {
    "id": 1,
    "guardian_id": 1,
    "name": "Aluno Teste"
  },
  "wallet": {
    "balance": 976.95,
    "currency": "D$"
  },
  "progress": {
    "completed_percentage": 80,
    "total_modules": 6,
    "completed_modules": 4
  },
  "modules": [
    {
      "id": 1,
      "title": "Introdução",
      "status": "completed",
      "reward": 500
    },
    {
      "id": 5,
      "title": "Módulo Teste",
      "status": "available",
      "reward": 542
    }
  ],
  "announcements": [
    {
      "id": 1,
      "title": "Bem-vindos ao novo ano letivo 2025",
      "content": "Boas-vindas aos alunos e responsáveis.",
      "published_date": "2025-10-07"
    }
  ]
}
```

---

## ⚙️ Configurações e Constantes

### URL Base
```
/app/dashboard
```

### Tema (Template)
```
themes/inshock-app/
```

### View Engine
```
Plates (league/plates v3.4)
```

### Session Key para User
```
$_SESSION['user'] ou ModelAuth::user()
```

---

## 🐛 Debugging e Monitoramento

### Linhas Comentadas (em App.php)

```php
// (new ModelAccess())->report();     // Reports de acesso
// (new ModelOnline())->report();     // Status online
```

Essas podem ser descomentadas para monitorar:
- Acessos ao dashboard
- Usuários online em tempo real

---

## 📝 Checklist de Implementação

- [x] Autenticação de usuário
- [x] Validação de role (ROLE_RESPONSAVEL)
- [x] Busca de guardião
- [x] Busca de aluno
- [x] Layout responsivo
- [x] Tema claro/escuro
- [x] Cards de status
- [x] Grid de módulos
- [x] Estados de módulos (Finalizado/Disponível/Bloqueado)
- [x] Sidebar de avisos
- [x] Footer
- [x] Animações de loading
- [ ] Integração com dados reais do BD
- [ ] API de módulos dinâmicos
- [ ] API de avisos dinâmicos
- [ ] API de carteira (atualização em tempo real)

---

## 🚀 Próximas Melhorias

1. **Carregamento Dinâmico de Módulos**
   - Buscar módulos do BD baseado em progresso do aluno
   - Desbloquear módulos sequencialmente

2. **Atualização em Tempo Real**
   - WebSocket para saldo de carteira
   - Notificações de novas recompensas

3. **Analytics**
   - Tracking de tempo gasto em módulos
   - Engajamento do aluno

4. **Gamificação Avançada**
   - Badges/Troféus
   - Leaderboard
   - Desafios diários

5. **Responsividade Mobile**
   - Menu hamburger
   - Touch gestures para módulos

---

## 📚 Referências

- **Framework:** Inshock PHP+MVC
- **Template Engine:** Plates (league/plates)
- **CSS Framework:** Tailwind CSS
- **Ícones:** SVG inline (Heroicons style)
- **Documentação:** [Dashboard.md](/paginas-app/Dashboard.md)

---

**Documentado por:** Axiom (inshock-master)
**Última atualização:** 03/02/2026
**Status:** ✅ Completo e Validado
