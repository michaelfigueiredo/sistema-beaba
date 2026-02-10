```markdown
# CLAUDE.md - Beabá Do Dindin

Guia de desenvolvimento para Claude Code no projeto Beabá Do Dindin.

## Visão Geral do Projeto

**Beabá Do Dindin** é uma plataforma educacional PHP para ensino de educação financeira no Brasil. LMS com módulos de aprendizado, gamificação, carteira digital e dashboards administrativos.

## Acesso ao Sistema

```
URL: https://localhost/beabadodindin/sistema-claude-v2/app
```

## Stack Tecnológica

- **PHP**: 8.2+ (8.3+ preferencial)
- **Framework**: CoffeeCode (Router v2, DataLayer v2, League Plates v3)
- **Database**: MySQL/MariaDB com PDO
- **Libraries**: Firebase JWT, Monolog, PHPMailer, dompdf, Pagar.me
- **Ambiente**: XAMPP (Windows)

## Comandos Essenciais

### Windows (XAMPP)
```batch
:: Servidor desenvolvimento
php -S localhost:8000

:: Dependências
composer install
composer dump-autoload

:: Logs
Get-Content log\*.log -Tail 50

:: Database
mysql -u root db_beabadodindin_via

:: Cronjobs
php cronjob/sendEmail.php
php cronjob/gameYields.php
```

### Unix/Linux/Mac
```bash
# Servidor
php -S localhost:8000

# Dependências
composer install
composer dump-autoload

# Logs
tail -50 log/*.log
tail -f log/*.log

# Database
mysql -u root db_beabadodindin_via
```

## Estrutura de Diretórios

```
source/
├── Boot/              # Config.php + Helpers.php (150+ funções)
├── Core/              # Controller, Model, View base
├── Controllers/       # Web, App, Auth, Admin, Company, Error
├── Models/            # Models do sistema (48 modelos)
├── Services/          # Lógica de negócio (88 serviços)
├── Support/           # Log, Email, PDF, Upload
└── Integrations/      # Mail, Payment, Storage

routers/               # web.php, app.php, admin.php, company.php, error.php
themes/                # Temas League Plates
  └── inshock-app/
      ├── assets/
      │   ├── css/           # Seus arquivos CSS individuais
      │   ├── js/            # Seus arquivos JS individuais
      │   ├── images/
      │   ├── scripts.js     # MINIFICADO - NÃO EDITAR
      │   └── style.css      # MINIFICADO - NÃO EDITAR
      └── includes/
          ├── _theme_app.php
          ├── header.php
          └── footer.php

shared/
└── designsystem/      # Design System (SOMENTE LEITURA)

storage/               # Uploads, cache, arquivos gerados
log/                   # Logs da aplicação
cronjob/               # Jobs background
_docs/
├── _database/         # Schemas do banco
├── _design-system/    # Documentação do Design System
└── _estrutura/        # Estrutura e páginas do sistema
```

## REGRAS CRÍTICAS

### 1. Design System & Assets (CRÍTICO)

**NUNCA EDITE:**
- ❌ `shared/designsystem/*` (somente leitura)
- ❌ `themes/*/assets/style.css` (minificado)
- ❌ `themes/*/assets/scripts.js` (minificado)

**SEMPRE CRIE:**
- ✅ Novos arquivos CSS: `themes/{tema}/assets/css/{nome-arquivo}.css`
- ✅ Novos arquivos JS: `themes/{tema}/assets/js/{nome-arquivo}.js`
- ✅ Use **prefixos** nas classes CSS customizadas (ex: `dashboard-card`, `module-header`)

**JavaScript:**
- Use **jQuery** sempre que possível
- Minificação automática via `source/Boot/Minify/{Theme}.php`

### 2. Estrutura de Controllers (OBRIGATÓRIA)

```php
<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\User\ModelUser;
use Source\Models\System\School\ModelSchool;

/**
 * Class Dashboard
 * Controla a tela inicial do Admin
 */
class Dashboard extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Overview (cards + gráficos)
     *
     * @param array|null $data
     * @return void
     */
    public function overview(?array $data): void
    {
        // SEMPRE sanitizar dados
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Lógica do controller
        $usersCount = (new ModelUser())->find()->count();

        // SEO + params
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Dashboard",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;

        $params["page"] = "dashboard";
        $params["app"] = "dashboard/overview";
        $params["message"] = flash();

        echo $this->view->render("dashboard", $params);
    }
}
```

**Elementos Obrigatórios:**
- Namespace correto PSR-4
- DocBlocks em classe e métodos
- `filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS)` em métodos públicos
- `$params["head"]` com SEO
- `$params["lgpd"]`, `$params["template"]`, `$params["permissions"]`, `$params["user"]`
- `$params["message"] = flash()`
- `echo $this->view->render()`

### 3. Estrutura de Views (OBRIGATÓRIA)

```php
<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<div class="dashboard-container">
    <div class="dashboard-welcome">
        <h1>Olá, <span class="highlight"><?= htmlspecialchars($student->name ?? $user->name ?? 'Aluno') ?>!</span></h1>
    </div>

    <!-- Conteúdo da página -->
</div>

<?php $this->insert("includes/footer"); ?>
```

**Elementos Obrigatórios:**
- `$this->layout("_theme_app", ["head" => $head ?? ""])`
- `<?php $this->insert("includes/header"); ?>`
- `<?php $this->insert("includes/footer"); ?>`
- SEMPRE use `htmlspecialchars()` para output de variáveis
- Classes CSS com prefixos descritivos

### 4. Nomenclatura de Arquivos (CRÍTICO)

**Mesmo nome para PHP, HTML e CSS:**
```
Controller:  source/Controllers/App/Dashboard.php
View:        themes/inshock-app/dashboard.php
CSS:         themes/inshock-app/assets/css/dashboard.css
JS:          themes/inshock-app/assets/js/dashboard.js
```

**Padrões:**
- Controllers: `PascalCase` → `Dashboard.php`
- Models: `Model{Entity}` → `ModelUser.php`
- Services: `{Entity}Service` → `ProgressService.php`
- Views: `kebab-case.php` → `dashboard.php`
- CSS/JS: `kebab-case` → `dashboard.css`, `dashboard.js`
- Tabelas DB: `snake_case` → `lesson_completions`

### 5. Separação API/View (OBRIGATÓRIA)

**NUNCA misture:**
- ❌ Renderização HTML + Resposta JSON no mesmo controller

**SEMPRE separe:**
- ✅ Controllers de view: `source/Controllers/App/Dashboard.php`
- ✅ Controllers de API: `source/Controllers/Api/Dashboard.php`

**Se encontrar código misto: REFATORE IMEDIATAMENTE**

### 6. Segurança (OBRIGATÓRIA)

```php
// CSRF em formulários
public function save() {
    $this->csrfValidate(); // OBRIGATÓRIO
    $data = filter_var_array($this->request->post(), FILTER_SANITIZE_SPECIAL_CHARS);
    // ...
}
```

**Template:**
```html
<form method="POST" action="<?= url() ?>/app/save">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <!-- campos -->
</form>
```

**Queries SQL:**
```php
// SEMPRE use parâmetros nomeados
$user = (new ModelUser())
    ->find("email = :email", "email={$email}")
    ->fetch();

// NUNCA concatene strings
// ❌ ->find("email = '{$email}'")
```

**Output:**
```php
// SEMPRE escape
<?= htmlspecialchars($variable) ?>
```

## Arquitetura Principal

### Controllers Pai
- `App` → Estudantes/responsáveis (ROLE_ESTUDANTE, ROLE_RESPONSAVEL)
- `Admin` → Administradores (ROLE_ADMIN)
- `Company` → Gerentes escola (ROLE_GERENTE)
- `Web` → Público (sem auth)
- `Error` → Páginas erro

**Propriedades disponíveis em controllers:**
- `$this->view` → League Plates
- `$this->message` → Flash messages
- `$this->user` → Usuário autenticado
- `$this->request` → Dados HTTP
- `$this->seo` → Meta tags
- `$this->template` → Template atual
- `$this->permission` → Permissões usuário

### Models

```php
class ModelUser extends Model {
    public $table = "users"; // OBRIGATÓRIO - nome exato da tabela DB
}

// Uso
$user = (new ModelUser())->find("id = :id", "id=5")->fetch();
$users = (new ModelUser())->find("active = :a", "a=1")->fetch(true); // array

// CRUD
$user->data = ["name" => "João"];
$user->save(); // INSERT/UPDATE automático
$user->destroy(); // DELETE
```

### Services

Use para:
- Lógica complexa (cálculos, rankings)
- Workflows multi-etapa
- Lógica reutilizável
- Validação/transformação

```php
class ProgressService {
    public function calculateProgress(int $studentId): float {
        // Lógica de negócio
        return $percentage;
    }
}

// No controller
$service = new ProgressService();
$progress = $service->calculateProgress($this->user->data['id']);
```

### Routing

```php
// routers/app.php
$router->namespace("Source\Controllers\App");
$router->group("app");

$router->get("/dashboard", "Dashboard:overview");
$router->post("/save", "Profile:save"); // Precisa CSRF
```

## Helpers & Constantes Globais

**Sempre use do `Helpers.php`:**

```php
// URLs
url()                    // Base URL sistema
route("Controller:method") // Gerar rota
back()                   // Página anterior

// Auth
auth()                   // Usuário autenticado
csrf_token()             // Token CSRF
session()                // Sessão

// Formatação
money($value)            // Formatar moeda
percent($current, $total) // Porcentagem
mask($string, $pattern)  // Mascarar dados

// Debug
dd($var)                 // Dump e die
dump($var)               // Dump
```

**Sempre use do `Config.php`:**

```php
CONF_URL_BASE           // URL base
CONF_DB_HOST            // Host DB
CONF_DB_NAME            // Nome DB
CONF_MAIL_HOST          // SMTP
CONF_PAGARME_MODE       // Payment mode
CONF_SITE_NAME          // Nome site
CONF_VIEW_APP           // Tema app
```

## Protocolo de Inicialização de Tarefa (CRÍTICO)

**ANTES de escrever código:**

1. **Descoberta**: Liste quais arquivos de `_docs/_playbooks/` você vai ler
2. **Confirmação**: Confirme que entendeu os padrões específicos
3. **Documentação**: Verifique `_docs/_database/`, `_docs/_estrutura/`, `_docs/_design-system/`
4. **Código**: Só então escreva o código

**NUNCA escreva código sem confirmar os padrões primeiro**

## Workflow de Desenvolvimento

### Adicionar Nova Funcionalidade

1. **Rota** (`routers/app.php`):
```php
$router->get("/minha-feature", "MyFeature:index");
$router->post("/minha-feature/save", "MyFeature:save");
```

2. **Controller** (`source/Controllers/App/MyFeature.php`):
```php
namespace Source\Controllers\App;

class MyFeature extends App {
    public function index(?array $data): void {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        
        // Lógica
        $items = (new ModelItem())->fetch(true);
        
        // Params
        $params = [];
        $params["head"] = $this->seo->render(/* ... */);
        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["items"] = $items;
        $params["message"] = flash();
        
        echo $this->view->render("my-feature", $params);
    }
}
```

3. **View** (`themes/inshock-app/my-feature.php`):
```php
<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>
<?php $this->insert("includes/header"); ?>

<div class="my-feature-container">
    <!-- Conteúdo -->
</div>

<?php $this->insert("includes/footer"); ?>
```

4. **CSS** (`themes/inshock-app/assets/css/my-feature.css`):
```css
/* Prefixo my-feature- em todas as classes */
.my-feature-container {
    /* estilos */
}
```

5. **Teste**:
- Navegar: `https://localhost/beabadodindin/sistema-claude-v2/app/minha-feature`
- Verificar logs: `Get-Content log\*.log -Tail 50`
- Testar formulários
- Verificar diferentes roles

## Checklist Antes de Commitar

- [ ] Código segue estrutura obrigatória de controller
- [ ] View segue estrutura obrigatória
- [ ] Arquivos com mesmo nome (PHP, HTML, CSS)
- [ ] `filter_var_array()` em métodos públicos
- [ ] CSRF em formulários POST/PUT/DELETE
- [ ] `htmlspecialchars()` em outputs
- [ ] Parâmetros nomeados em queries SQL
- [ ] CSS em arquivo separado com prefixos
- [ ] JS em arquivo separado
- [ ] Não editou `style.css` ou `scripts.js` minificados
- [ ] Não editou `shared/designsystem/`
- [ ] Usou `url()` para links
- [ ] Usou constantes `CONF_*` e helpers
- [ ] Testou no navegador
- [ ] Sem erros em `/log/`
- [ ] Documentação atualizada em `_docs/`
- [ ] `composer dump-autoload` se criou classes

## Debugging

```bash
# Ver erros
Get-Content log\*.log -Tail 50

# Sintaxe PHP
php -l source/Controllers/App/MyFile.php

# Testar DB
mysql -u root db_beabadodindin_via
```

**Problemas Comuns:**

| Erro | Causa | Fix |
|------|-------|-----|
| Página branca | Exception não capturada | Verificar `/log/` |
| "Class not found" | PSR-4 errado | `composer dump-autoload` |
| "Table not found" | Nome tabela errado | Verificar `$table` no Model |
| CSRF fail | Token ausente | Adicionar `<input name="csrf">` |
| Assets não carregam | Caminho errado | Usar `url()` ou `theme()` |

## Agentes & Comandos Claude

**Carregar sempre:**
- `.claude/agents/inshock-dev.md` → Agente de desenvolvimento
- `.claude/commands/inshock-review.md` → Comando de review

**Uso:**
```
/inshock-dev → Ativar modo desenvolvimento
/inshock-review → Revisar código antes de commit
```

## Comunicação

- **Chat/Explicações**: SEMPRE em Português (PT-BR)
- **Código/Docs**: SEMPRE em Inglês
- **Commits**: Português descritivo

## Referências Essenciais

**Documentação:**
- `_docs/_database/` → Schemas DB
- `_docs/_design-system/` → Design System
- `_docs/_estrutura/` → Estrutura páginas
- `_docs/_playbooks/` → Padrões específicos

**Código Base:**
- `source/Boot/Config.php` → Constantes
- `source/Boot/Helpers.php` → Funções auxiliares
- `source/Core/` → Classes base
- `.claude/agents/inshock-dev.md` → Regras desenvolvimento

## Princípios Fundamentais

1. **Segurança Primeiro**: CSRF, SQL Injection, XSS
2. **Separação de Responsabilidades**: Controller/Service/Model/View
3. **Design System**: Use `shared/designsystem/`, não edite
4. **Nomenclatura Consistente**: Mesmo nome para arquivos relacionados
5. **PSR-4 Estrito**: Namespace = estrutura diretórios
6. **Documentação Atualizada**: Mudanças refletidas em `_docs/`
7. **Testes Manuais**: Sempre teste no navegador antes de commitar

**Lembre-se:**
- Verificar logs PRIMEIRO ao debugar
- `composer dump-autoload` após criar classes
- Nunca commitar credenciais ou `vendor/`
- Assets customizados em pastas `css/` e `js/`
- jQuery é padrão para JS

```markdown
## Estrutura de Diretórios de Views (Detalhada)

```
themes/inshock-app/
├── _theme_app.php              # Layout principal
├── includes/
│   ├── header.php              # Header global
│   ├── footer.php              # Footer global
│   └── _message.php            # Componente de mensagens flash
├── dashboard.php               # Dashboard principal
├── profile.php                 # Perfil do usuário
├── modules/
│   ├── list.php                # Lista de módulos
│   ├── detail.php              # Detalhes do módulo
│   └── lesson.php              # Visualização de aula
├── wallet/
│   ├── index.php               # Carteira digital
│   └── transactions.php        # Histórico de transações
├── games/
│   └── index.php               # Lista de jogos
├── assets/
│   ├── css/                    # SEUS arquivos CSS aqui
│   │   ├── dashboard.css
│   │   ├── profile.css
│   │   └── modules.css
│   ├── js/                     # SEUS arquivos JS aqui
│   │   ├── dashboard.js
│   │   ├── profile.js
│   │   └── modules.js
│   ├── images/
│   │   └── logo.png
│   ├── style.css               # MINIFICADO - NÃO EDITAR
│   └── scripts.js              # MINIFICADO - NÃO EDITAR
```

## Padrões de Nomenclatura CSS (Design System)

### Classes do Design System (Somente Leitura)

**NUNCA crie classes com esses nomes - são do Design System:**

```css
/* Layout */
.container, .grid, .flex, .section

/* Tipografia */
.heading-1, .heading-2, .text-body, .text-small

/* Cores */
.bg-primary, .bg-secondary, .text-primary, .text-secondary

/* Espaçamento */
.mt-1, .mt-2, .p-4, .gap-2

/* Componentes */
.btn, .card, .badge, .alert
```

### Classes Customizadas (Suas)

**SEMPRE use prefixos descritivos baseados no contexto:**

```css
/* Dashboard */
.dashboard-container
.dashboard-welcome
.dashboard-card
.dashboard-stat-value

/* Module */
.module-header
.module-card
.module-lesson-item
.module-progress-bar

/* Wallet */
.wallet-balance
.wallet-transaction
.wallet-icon

/* Profile */
.profile-avatar
.profile-info
.profile-form
```

**Padrão de Nomenclatura:**
- `{contexto}-{elemento}-{modificador}`
- Contexto: área da aplicação (dashboard, module, wallet)
- Elemento: tipo do componente (card, button, header)
- Modificador: variação (active, disabled, large)

**Exemplos:**
```css
.dashboard-card-large
.module-button-primary
.wallet-transaction-pending
.profile-form-error
```

## Padrão de Templates League Plates

### Template Principal (_theme_app.php)

```php
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= $head ?>
    
    <!-- Design System (SEMPRE incluir) -->
    <link rel="stylesheet" href="<?= url() ?>/shared/designsystem/css/reset.css">
    <link rel="stylesheet" href="<?= url() ?>/shared/designsystem/css/variables.css">
    <link rel="stylesheet" href="<?= url() ?>/shared/designsystem/css/typography.css">
    <link rel="stylesheet" href="<?= url() ?>/shared/designsystem/css/layout.css">
    
    <!-- Tema (minificado) -->
    <link rel="stylesheet" href="<?= theme("/assets/style.css", CONF_VIEW_APP) ?>">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?= $this->section("content") ?>
    
    <!-- Scripts do tema (minificado) -->
    <script src="<?= theme("/assets/scripts.js", CONF_VIEW_APP) ?>"></script>
</body>
</html>
```

### Includes Padrão

**Header (includes/header.php):**
```php
<header class="app-header">
    <div class="app-header-container">
        <div class="app-header-logo">
            <img src="<?= url() ?>/shared/designsystem/images/logo.png" alt="Beabá Do Dindin">
        </div>
        
        <nav class="app-header-nav">
            <a href="<?= url() ?>/app/dashboard" class="app-header-link">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="<?= url() ?>/app/modulos" class="app-header-link">
                <i class="fas fa-book"></i> Módulos
            </a>
            <a href="<?= url() ?>/app/carteira" class="app-header-link">
                <i class="fas fa-wallet"></i> Carteira
            </a>
        </nav>
        
        <div class="app-header-user">
            <span><?= htmlspecialchars($user->name ?? 'Usuário') ?></span>
            <a href="<?= url() ?>/app/logout" class="app-header-logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</header>

<?php if (isset($message) && $message): ?>
    <?= $this->insert("includes/_message", ["message" => $message]) ?>
<?php endif; ?>
```

**Footer (includes/footer.php):**
```php
<footer class="app-footer">
    <div class="app-footer-container">
        <p>&copy; <?= date('Y') ?> Beabá Do Dindin. Todos os direitos reservados.</p>
    </div>
</footer>
```

**Mensagens Flash (includes/_message.php):**
```php
<?php if (!empty($message)): ?>
    <div class="message-container message-<?= $message->getType() ?>">
        <div class="message-icon">
            <?php if ($message->getType() === 'success'): ?>
                <i class="fas fa-check-circle"></i>
            <?php elseif ($message->getType() === 'error'): ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php elseif ($message->getType() === 'warning'): ?>
                <i class="fas fa-exclamation-triangle"></i>
            <?php else: ?>
                <i class="fas fa-info-circle"></i>
            <?php endif; ?>
        </div>
        <div class="message-content">
            <div class="message-title"><?= htmlspecialchars($message->getText()) ?></div>
        </div>
        <button class="message-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
<?php endif; ?>
```

## Padrão de Formulários

### Estrutura Básica

```php
<form method="POST" action="<?= url() ?>/app/rota/save" class="form-container">
    <!-- CSRF Token (OBRIGATÓRIO) -->
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    
    <!-- Campo de texto -->
    <div class="form-group">
        <label for="name" class="form-label">Nome</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            class="form-input"
            value="<?= htmlspecialchars($data->name ?? '') ?>"
            required
        >
    </div>
    
    <!-- Campo de email -->
    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            class="form-input"
            value="<?= htmlspecialchars($data->email ?? '') ?>"
            required
        >
    </div>
    
    <!-- Select -->
    <div class="form-group">
        <label for="type" class="form-label">Tipo</label>
        <select id="type" name="type" class="form-select" required>
            <option value="">Selecione...</option>
            <option value="1" <?= ($data->type ?? '') == '1' ? 'selected' : '' ?>>Tipo 1</option>
            <option value="2" <?= ($data->type ?? '') == '2' ? 'selected' : '' ?>>Tipo 2</option>
        </select>
    </div>
    
    <!-- Textarea -->
    <div class="form-group">
        <label for="description" class="form-label">Descrição</label>
        <textarea 
            id="description" 
            name="description" 
            class="form-textarea"
            rows="5"
        ><?= htmlspecialchars($data->description ?? '') ?></textarea>
    </div>
    
    <!-- Checkbox -->
    <div class="form-group">
        <label class="form-checkbox">
            <input 
                type="checkbox" 
                name="active" 
                value="1"
                <?= ($data->active ?? false) ? 'checked' : '' ?>
            >
            <span>Ativo</span>
        </label>
    </div>
    
    <!-- Botões -->
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Salvar
        </button>
        <a href="<?= url() ?>/app/voltar" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
        </a>
    </div>
</form>
```

### Validação no Controller

```php
public function save(?array $data): void
{
    $this->csrfValidate(); // OBRIGATÓRIO
    
    $data = filter_var_array($this->request->post(), FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Validação básica
    if (empty($data['name']) || empty($data['email'])) {
        $this->message->error("Nome e email são obrigatórios");
        $this->request->redirect(url() . "/app/formulario");
        return;
    }
    
    // Validação de email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $this->message->error("Email inválido");
        $this->request->redirect(url() . "/app/formulario");
        return;
    }
    
    // Salvar
    try {
        $model = new ModelData();
        $model->data = [
            "name" => $data['name'],
            "email" => $data['email'],
            "type" => $data['type'] ?? null,
            "description" => $data['description'] ?? null,
            "active" => isset($data['active']) ? 1 : 0,
            "created_at" => date("Y-m-d H:i:s")
        ];
        $model->save();
        
        $this->message->success("Dados salvos com sucesso!");
        $this->request->redirect(url() . "/app/lista");
    } catch (Exception $e) {
        Log::error("Erro ao salvar", ["error" => $e->getMessage()]);
        $this->message->error("Erro ao salvar. Tente novamente.");
        $this->request->redirect(url() . "/app/formulario");
    }
}
```

## Padrão de Listagens

### View com Tabela

```php
<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>
<?php $this->insert("includes/header"); ?>

<div class="list-container">
    <div class="list-header">
        <h1>Lista de Itens</h1>
        <a href="<?= url() ?>/app/item/novo" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Item
        </a>
    </div>
    
    <?php if (!empty($items)): ?>
        <div class="list-table-container">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item->id) ?></td>
                            <td><?= htmlspecialchars($item->name) ?></td>
                            <td><?= htmlspecialchars($item->email) ?></td>
                            <td>
                                <span class="badge badge-<?= $item->active ? 'success' : 'danger' ?>">
                                    <?= $item->active ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($item->created_at)) ?></td>
                            <td class="list-table-actions">
                                <a href="<?= url() ?>/app/item/<?= $item->id ?>/editar" 
                                   class="btn btn-sm btn-info" 
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button 
                                    onclick="deleteItem(<?= $item->id ?>)" 
                                    class="btn btn-sm btn-danger"
                                    title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (isset($paginator)): ?>
            <div class="list-pagination">
                <?= $paginator->render() ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="list-empty">
            <i class="fas fa-inbox"></i>
            <p>Nenhum item encontrado</p>
            <a href="<?= url() ?>/app/item/novo" class="btn btn-primary">
                <i class="fas fa-plus"></i> Criar Primeiro Item
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteItem(id) {
    if (!confirm('Tem certeza que deseja excluir este item?')) {
        return;
    }
    
    $.ajax({
        url: '<?= url() ?>/app/item/' + id + '/delete',
        method: 'POST',
        data: {
            csrf: '<?= csrf_token() ?>'
        },
        success: function(response) {
            window.location.reload();
        },
        error: function() {
            alert('Erro ao excluir item');
        }
    });
}
</script>

<?php $this->insert("includes/footer"); ?>
```

### Controller com Paginação

```php
public function list(?array $data): void
{
    $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Paginação
    $page = (int)($this->request->get("page") ?? 1);
    $perPage = 20;
    
    $paginator = new Paginator($perPage);
    $paginator->paginate(
        (new ModelItem())->find("deleted_at IS NULL")->order("created_at DESC"),
        $page
    );
    
    $items = $paginator->data();
    
    // Params
    $params = [];
    $params["head"] = $this->seo->render(
        CONF_SITE_NAME . " - Lista de Itens",
        CONF_SITE_DESC,
        url(),
        theme("/assets/images/share.jpg", CONF_VIEW_APP)
    );
    
    $params["lgpd"] = Cookie::has($this->lgpd_key);
    $params["template"] = $this->template;
    $params["permissions"] = $this->permission;
    $params["user"] = $this->user;
    $params["items"] = $items;
    $params["paginator"] = $paginator;
    $params["message"] = flash();
    
    echo $this->view->render("list", $params);
}
```

## Padrão de AJAX

### JavaScript (jQuery)

```javascript
// Arquivo: themes/inshock-app/assets/js/dashboard.js

$(document).ready(function() {
    // Carregar dados via AJAX
    loadDashboardData();
    
    // Event listeners
    $('#refresh-button').on('click', function(e) {
        e.preventDefault();
        loadDashboardData();
    });
});

function loadDashboardData() {
    $.ajax({
        url: baseUrl + '/api/dashboard/stats',
        method: 'GET',
        dataType: 'json',
        beforeSend: function() {
            showLoader();
        },
        success: function(response) {
            if (response.success) {
                updateDashboard(response.data);
            } else {
                showError(response.message);
            }
        },
        error: function(xhr, status, error) {
            showError('Erro ao carregar dados');
            console.error(error);
        },
        complete: function() {
            hideLoader();
        }
    });
}

function updateDashboard(data) {
    $('#users-count').text(data.users);
    $('#modules-count').text(data.modules);
    $('#progress').text(data.progress + '%');
}

function showLoader() {
    $('.loader').show();
}

function hideLoader() {
    $('.loader').hide();
}

function showError(message) {
    alert(message); // Ou use um toast/modal
}
```

### Controller API

```php
namespace Source\Controllers\Api;

use Source\Core\Controller;

class Dashboard extends Controller
{
    public function stats(?array $data): void
    {
        header('Content-Type: application/json');
        
        try {
            $usersCount = (new ModelUser())->find()->count();
            $modulesCount = (new ModelModule())->find()->count();
            $progress = $this->calculateProgress();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'users' => $usersCount,
                    'modules' => $modulesCount,
                    'progress' => $progress
                ]
            ]);
        } catch (Exception $e) {
            Log::error("API error", ["error" => $e->getMessage()]);
            
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao carregar dados'
            ]);
        }
    }
}
```

## Padrão de Upload de Arquivos

### Formulário

```php
<form method="POST" action="<?= url() ?>/app/upload" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    
    <div class="form-group">
        <label for="file" class="form-label">Selecione um arquivo</label>
        <input 
            type="file" 
            id="file" 
            name="file" 
            class="form-input"
            accept=".jpg,.jpeg,.png,.pdf"
            required
        >
        <small class="form-help">Formatos aceitos: JPG, PNG, PDF. Tamanho máximo: 2MB</small>
    </div>
    
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-upload"></i> Enviar Arquivo
    </button>
</form>
```

### Controller

```php
public function upload(?array $data): void
{
    $this->csrfValidate();
    
    if (empty($_FILES['file'])) {
        $this->message->error("Nenhum arquivo selecionado");
        $this->request->redirect(url() . "/app/formulario");
        return;
    }
    
    try {
        $uploader = new Upload("storage/uploads");
        $uploader->setSize(2097152); // 2MB
        $uploader->setExtension("jpg", "jpeg", "png", "pdf");
        
        if (!$uploader->upload($_FILES['file'])) {
            $this->message->error($uploader->error);
            $this->request->redirect(url() . "/app/formulario");
            return;
        }
        
        $filename = $uploader->getResult();
        
        // Salvar no banco
        $model = new ModelFile();
        $model->data = [
            "user_id" => $this->user->data['id'],
            "filename" => $filename,
            "original_name" => $_FILES['file']['name'],
            "path" => "storage/uploads/{$filename}",
            "created_at" => date("Y-m-d H:i:s")
        ];
        $model->save();
        
        $this->message->success("Arquivo enviado com sucesso!");
        $this->request->redirect(url() . "/app/arquivos");
    } catch (Exception $e) {
        Log::error("Upload error", ["error" => $e->getMessage()]);
        $this->message->error("Erro ao enviar arquivo");
        $this->request->redirect(url() . "/app/formulario");
    }
}
```

## Padrão de Exportação (PDF/Excel)

### PDF com dompdf

```php
use Dompdf\Dompdf;
use Dompdf\Options;

public function exportPdf(?array $data): void
{
    $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Buscar dados
    $items = (new ModelItem())->find()->fetch(true);
    
    // Gerar HTML
    $html = $this->view->render("reports/pdf-template", [
        "items" => $items,
        "date" => date('d/m/Y H:i')
    ], true); // true = retorna string ao invés de echo
    
    // Configurar PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    // Download
    $dompdf->stream("relatorio_" . date('Y-m-d') . ".pdf", [
        "Attachment" => true // false para abrir no navegador
    ]);
}
```

### Template PDF

```php
<!-- themes/inshock-app/reports/pdf-template.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Relatório de Itens</h1>
    <p>Gerado em: <?= htmlspecialchars($date) ?></p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item->id) ?></td>
                    <td><?= htmlspecialchars($item->name) ?></td>
                    <td><?= htmlspecialchars($item->email) ?></td>
                    <td><?= date('d/m/Y', strtotime($item->created_at)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
```

## Padrão de Logs

### Uso de Logs

```php
use Source\Support\Log;

// Informação
Log::info("Usuário acessou dashboard", [
    "user_id" => $this->user->data['id'],
    "timestamp" => date("Y-m-d H:i:s")
]);

// Aviso
Log::warning("Tentativa de acesso negada", [
    "user_id" => $this->user->data['id'],
    "resource" => "/admin/users"
]);

// Erro
Log::error("Falha ao salvar dados", [
    "user_id" => $this->user->data['id'],
    "error" => $e->getMessage(),
    "trace" => $e->getTraceAsString()
]);

// Debug
Log::debug("Query executada", [
    "query" => $sql,
    "params" => $params,
    "duration" => $duration
]);
```

### Visualizar Logs

```bash
# Windows PowerShell
Get-Content log\*.log -Tail 100 -Wait

# Windows CMD
type log\*.log | more

# Linux/Mac
tail -f log/*.log
tail -100 log/*.log
```

## Atualização de Documentação

**Quando alterar estrutura, SEMPRE atualize:**

1. `_docs/_estrutura/` - Mapeamento de páginas
2. `_docs/_database/` - Schema se alterar BD
3. `_docs/_design-system/` - Se criar novos componentes
4. `CLAUDE.md` - Se criar novos padrões

**Formato de atualização estrutura:**

```markdown
# Estrutura - Dashboard

**Rota:** `/app/dashboard`
**Controller:** `Source\Controllers\App\Dashboard::overview()`
**View:** `themes/inshock-app/dashboard.php`
**CSS:** `themes/inshock-app/assets/css/dashboard.css`
**JS:** `themes/inshock-app/assets/js/dashboard.js`

## Descrição
Dashboard principal do estudante com visão geral de progresso, módulos e carteira digital.

## Funcionalidades
- Exibir saldo da carteira
- Listar módulos disponíveis
- Mostrar progresso geral
- Exibir comunicados

## Dependências
- ModelStudent
- ModelModule
- ModelWallet
- ModelNews
- ProgressService
