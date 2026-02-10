<?php

/******************************************************************
 * EMPRESAS ROUTES
 ******************************************************************/

// Dashboard
$router->namespace("Source\Controllers\Company");
$router->group("painel");

// Dashboard
$router->get("", "Dashboard:index");
$router->get("/", "Dashboard:index");

// Perfil
$router->get("/perfil", "Profile:index");
$router->post("/perfil/atualizar", "Profile:update");

// Turmas
$router->get("/turmas", "Classrooms:list");          // Lista de turmas
$router->get("/turmas/{id}", "Classrooms:details");  // Detalhes de turmas
$router->post("/turmas/criar", "Classrooms:create"); // Criar turma
$router->post("/turmas/editar", "Classrooms:edit");  // Editar turma
$router->post("/turmas/excluir", "Classrooms:delete"); // Excluir turma
$router->get("/turmas/load/{id}", "Classrooms:load"); // Carregar turma específica (AJAX)
$router->post("/turmas/importar-alunos", "Classrooms:importStudents"); // Carregar CSV de alunos (AJAX)


// Alunos
$router->get("/alunos", "Students:list");            // lista de alunos
$router->get("/alunos/{id}", "Students:details");     // detalhes de aluno
$router->post("/alunos/load/{id}", "Students:load");       // carrega aluno (AJAX)
$router->post("/alunos/criar", "Students:create");    // criar novo aluno
$router->post("/alunos/editar/{id}", "Students:edit");// editar aluno existente
$router->post("/alunos/classroom", "Students:classroom");// editar turma do aluno
$router->post("/alunos/excluir/{id}", "Students:delete"); // excluir aluno
$router->post("/alunos/importar", "Students:import"); // importar alunos (em massa)

// Professores
$router->get("/professores", "Teachers:list");             // lista de professores
$router->post("/professores/carregar", "Teachers:load");   // carrega professor (AJAX)
$router->post("/professores/criar", "Teachers:create");    // criar novo professor
$router->post("/professores/editar", "Teachers:edit");     // editar professor
$router->post("/professores/excluir", "Teachers:delete");  // excluir professor
$router->post("/professores/password", "Teachers:gereratePassword");  // senha professor

// Missões (DESABILITADO)
// $router->get("/missoes", "Missions:index");
// $router->post("/missoes/criar", "Missions:create");
// $router->post("/missoes/editar/{id}", "Missions:edit");
// $router->post("/missoes/excluir/{id}", "Missions:delete");

// Dinâmicas
$router->get("/dinamicas", "Dynamics:list");              // Lista de dinâmicas
$router->get("/dinamicas/{id}", "Dynamics:view");         // Visualização de dinâmica
$router->post("/dinamicas/load/{id}", "Dynamics:load");   // Carregar dinâmica (AJAX)

// Créditos IA (DESABILITADO)
// $router->get("/ia-creditos", "IaCredits:index");
// $router->post("/ia-creditos/conceder", "IaCredits:grant");
// $router->get("/ia-creditos/historico", "IaCredits:history");

// Relatórios
$router->get("/relatorios", "Reports:index");
$router->post("/relatorios/engajamento", "Reports:engagement");
$router->post("/relatorios/bncc", "Reports:bncc");

// Game Beabá Invest
$router->get("/game", "Game:index");                              // Lista de alunos com carteiras
$router->get("/game/aluno/{id}", "Game:student");                 // Detalhes do aluno
$router->post("/game/wallet/credit", "Game:creditWallet");        // Creditar na carteira
$router->post("/game/wallet/debit", "Game:debitWallet");          // Debitar da carteira
$router->post("/game/assets/add", "Game:addAsset");               // Adicionar ativo
$router->post("/game/assets/remove", "Game:removeAsset");         // Remover ativo
$router->post("/game/assets/transfer", "Game:transferAsset");     // Transferir ativo
$router->post("/game/investments/update", "Game:updateInvestments"); // Atualizar investimentos
$router->get("/game/yields/history", "Game:yieldsHistory");       // Histórico de rendimentos
$router->get("/game/transactions/history", "Game:transactionHistory"); // Histórico de transações


/**
 * Rotas de Tickets de Suporte
 * Namespace: Source\Controllers\Company
 */
// Lista de tickets
$router->get("/suporte", "SupportTickets:list");

// Detalhes do ticket
$router->get("/suporte/{id}", "SupportTickets:details");

// Criar ticket
$router->post("/suporte/criar", "SupportTickets:create");

// Adicionar resposta
$router->post("/suporte/responder", "SupportTickets:addMessage");

// Atualizar status
$router->post("/suporte/status", "SupportTickets:updateStatus");


/**
 * Rotas de Comunicados
 * Namespace: Source\Controllers\Company
 */

// Lista de Comunicados
$router->get("/comunicados", "News:list");
$router->get("/comunicados/load/{id}", "News:load");
$router->post("/comunicados/criar", "News:create");
$router->post("/comunicados/editar", "News:edit");
$router->post("/comunicados/excluir", "News:delete");


/******************************************************************
 * EMPRESAS ROUTES - AUTH
 ******************************************************************/

$router->namespace("Source\Controllers\Auth");

// Login
$router->group("painel/login");
$router->get("", "AuthCompany:login");
$router->post("", "AuthCompany:login");
$router->get("/", "AuthCompany:login");
$router->post("/", "AuthCompany:login");

// Logout
$router->group("painel");
$router->get("/logout", "AuthCompany:logout");
$router->get("/sair", "AuthCompany:logout");

// Recuperar senha
$router->group("painel");
$router->get("/forget", "AuthCompany:forget");
$router->post("/forget", "AuthCompany:forget");

// Redefinir senha
$router->group("painel");
$router->get("/reset", "AuthCompany:reset");
$router->post("/reset", "AuthCompany:reset");

// Termos de uso
// $router->group("painel");
// $router->get("/termos-de-uso", "AuthCompany:terms");
