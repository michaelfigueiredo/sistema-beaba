<?php

/******************************************************************
 * APP ROUTES
 ******************************************************************/
$router->namespace("Source\Controllers\App");
$router->group("app");

// Dashboard Campanha
$router->get("/", "Dashboard:dashboard");
$router->get("", "Dashboard:dashboard");

// Modulos
$router->get("/modulos/{slug}", "Modules:listLessons");
$router->get("/modulo/{slug}", "Modules:listLessons");
$router->get("/modulos/{slug}/review", "Modules:moduleReview");

// Aulas
$router->get("/aula/{slug}", "Lessons:lesson");
$router->post("/aula/progresso", "Lessons:recordProgress");

// Testes
$router->get("/prova/{module_slug}", "Tests:test");
$router->get("/prova/{module_slug}/refazer", "Tests:retake");
$router->post("/prova/submit", "Tests:submit");

// Carteira Digital
$router->get("/carteira/saldo", "Wallet:balance");

// Engajamento
$router->post("/engagement/track", "Engagement:track");
$router->get("/engagement/stats", "Engagement:stats");

// Perfil
$router->get("/perfil", "Profile:index");
$router->post("/perfil/atualizar-estudante", "Profile:updateStudent");
$router->post("/perfil/atualizar-responsavel", "Profile:updateGuardian");
$router->post("/perfil/alterar-senha", "Profile:updatePassword");

// Educação Financeira
$router->get("/educacao-financeira", "FinancialEducation:index");

// Como Funciona
$router->get("/como-funciona", "HowItWorks:index");

// Ranking
$router->get("/ranking", "Ranking:index");
$router->get("/ranking-test", "RankingTest:index");

// Progresso
$router->get("/progresso", "Progress:index");

// Área dos Pais
$router->get("/pais", "Parents:index");
$router->get("/pais/mesada", "Mesada:index");
$router->get("/pais/poupanca", "Poupanca:index");
$router->get("/pais/planejamento", "Planejamento:index");

// Game
$router->get("/game", "Game:invest");

// API Endpoints (Ajax)
$router->get("/game/api/state", "Game:apiState");          // Busca estado atual
$router->post("/game/api/roll", "Game:apiRoll");           // Jogar dados
$router->post("/game/api/buy", "Game:apiBuy");             // Comprar ativo
$router->post("/game/api/sell", "Game:apiSell");           // Vender ativo
$router->post("/game/api/collect", "Game:apiCollect");     // Coletar rendimentos
$router->post("/game/api/reset-board", "Game:apiResetBoard"); // Regenerar tabuleiro
$router->post("/game/api/turn", "Game:apiNextWeek");       // Avançar semana
$router->post("/game/api/invest", "Game:apiInvest");       // Aportar em fundos
$router->post("/game/api/withdraw", "Game:apiWithdraw");   // Resgatar de fundos
$router->get("/game/api/history", "Game:apiHistory");      // Histórico

/******************************************************************
 * APP ROUTES - AUTH
 ******************************************************************/
$router->namespace("Source\Controllers\Auth");
$router->group("app");

// Autenticação
$router->get("/login", "AuthApp:login");
$router->post("/login", "AuthApp:login");

// Sair do sistema
$router->get("/sair", "AuthApp:logout");

// Cadastro
$router->get("/cadastro", "AuthApp:register");

// Recuperação de senha
$router->get("/forget", "AuthApp:forget");
$router->post("/forget", "AuthApp:forget");
$router->get("/reset", "AuthApp:reset");
$router->post("/reset", "AuthApp:reset");

// Termos de uso
$router->get("/termos-de-uso", "AuthApp:terms");
$router->get("/termos-de-uso/{action}", "AuthApp:terms");


