# Beabá Do Dindin - Plataforma de Educação Financeira

> 🚀 **Primeira versão completa**: Plataforma educacional PHP para ensino de educação financeira no Brasil

## 📋 Visão Geral

**Beabá Do Dindin** é uma plataforma de educação financeira gamificada para estudantes. O sistema combina módulos de aprendizado estruturado com elementos de gamificação (pontos, carteira digital, investimentos simulados) para tornar o aprendizado mais engajante.

### Principais Características

- ✅ **Módulos de Aprendizado**: Conteúdo estruturado em módulos com aulas e testes
- ✅ **Gamificação Completa**: Sistema de pontos, ranking, badges, desafios
- ✅ **Carteira Digital (D$)**: Moeda virtual que aumenta com participação
- ✅ **Sistema de Investimentos**: Simule investimentos em diferentes tipos de fundos
- ✅ **Dashboard Interativo**: Visualização do progresso e estatísticas em tempo real
- ✅ **Dark Mode**: Suporte completo para modo escuro
- ✅ **Responsividade**: Funciona perfeitamente em desktop, tablet e mobile
- ✅ **Autenticação JWT**: Sistema seguro de autenticação
- ✅ **Multi-Role**: Suporte para estudante, responsável, professor, gerente e admin

## 🛠️ Stack Tecnológica

### Backend
- **PHP 8.2+** - Linguagem principal
- **CoffeeCode Framework v2** - Router e DataLayer customizados
- **MySQL/MariaDB** - Banco de dados relacional
- **PDO** - Abstração de banco de dados

### Frontend
- **League Plates v3** - Template engine seguro
- **HTML5 + CSS3** - Markup e estilos
- **JavaScript (jQuery)** - Interatividade
- **Chart.js** - Gráficos e visualizações
- **Font Awesome** - Ícones

### Design System
- **Beabá Design System v1.0** - Sistema de componentes próprio
- **CSS Variables** - Temas dinâmicos (light/dark)
- **Montserrat** - Tipografia

### Serviços Integrados
- **Firebase JWT** - Autenticação
- **Brevo/SendGrid** - Emails transacionais
- **Pagar.me** - Payment gateway (preparado para futura integração)
- **Monolog** - Logging
- **PHPMailer** - Envio de emails

## 📁 Estrutura do Projeto

```
beabadodindin/
├── source/
│   ├── Boot/              # Configurações (Config.php, Helpers.php)
│   ├── Core/              # Classes base (Controller, Model, View)
│   ├── Controllers/       # Controllers por módulo (App, Admin, Company, Web, Error)
│   ├── Models/            # Models do banco de dados
│   ├── Services/          # Lógica de negócio
│   ├── Support/           # Utilitários (Log, Email, PDF, Upload)
│   └── Integrations/      # Integrações externas
├── routers/               # Definição de rotas
│   ├── web.php           # Rotas públicas
│   ├── app.php           # Rotas autenticadas (alunos)
│   ├── admin.php         # Rotas admin
│   ├── company.php       # Rotas gerente
│   └── error.php         # Páginas de erro
├── themes/
│   └── inshock-app/      # Tema da aplicação
│       ├── assets/       # CSS, JS, imagens (customizados)
│       ├── includes/     # Partials (header, footer)
│       └── *.php         # Views (templates)
├── shared/
│   ├── designsystem/     # Design System (somente leitura)
│   └── admlite/          # Template AdminLTE
├── storage/              # Arquivos de upload e cache
├── log/                  # Logs da aplicação
├── cronjob/              # Jobs automatizados
├── _docs/                # Documentação técnica
├── composer.json         # Dependências PHP
└── .env.example          # Template de configuração
```

## 🚀 Como Começar

### Pré-requisitos

- PHP 8.2+
- MySQL 5.7+ ou MariaDB 10.2+
- Composer
- Node.js (opcional, para ferramentas de build)

### Instalação

1. **Clone o repositório**
```bash
git clone https://github.com/michaelfigueiredo/sistema-beaba.git
cd sistema-beaba
```

2. **Instale as dependências**
```bash
composer install
composer dump-autoload
```

3. **Configure o ambiente**
```bash
cp .env.example .env
# Edite .env com suas credenciais
```

4. **Crie o banco de dados**
```bash
mysql -u root < _docs/_database/Dump20260203.sql
```

5. **Inicie o servidor**
```bash
php -S localhost:8000
```

6. **Acesse a aplicação**
```
http://localhost:8000
```

## 📚 Documentação

### Arquitetura
- `/CLAUDE.md` - Guia de desenvolvimento (padrões e conventions)
- `/_docs/_estrutura/` - Mapeamento de páginas
- `/_docs/_database/` - Schema do banco de dados
- `/_docs/_design-system/` - Documentação do Design System

## 🔐 Segurança

O projeto segue as melhores práticas de segurança:

- ✅ **CSRF Protection** - Tokens em todos os formulários
- ✅ **SQL Injection Prevention** - Parâmetros nomeados em queries
- ✅ **XSS Prevention** - Output escapado por padrão
- ✅ **Sensitive Data** - Credenciais em variáveis de ambiente (.env)
- ✅ **Password Hashing** - PASSWORD_DEFAULT (bcrypt)
- ✅ **JWT Authentication** - Tokens seguros

## 📞 Suporte

Para problemas, sugestões ou perguntas:
- Issues: https://github.com/michaelfigueiredo/sistema-beaba/issues

## 📄 Licença

Este projeto está sob a licença MIT.

---

**Status**: ✅ Primeira versão completa (v1.0)
**Última atualização**: Fevereiro 2026
**Versão PHP**: 8.2+
