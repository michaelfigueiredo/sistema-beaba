<?php

$router->namespace("Source\Controllers\Admin");
$router->group("admin");

// CONTROLLERS
// ***************************************************************************************************

// Dashboard
$router->get("", "Dashboard:overview");        // Página inicial do painel
$router->get("/", "Dashboard:overview");       // Alias da rota inicial do painel

// Usuários
$router->get("/usuarios", "Users:list");                       // Lista todos os usuários
$router->post("/usuarios/criar", "Users:create");               // Cria novo usuário
$router->post("/usuarios/{id}/carregar", "Users:load");         // Carrega dados de um usuário específico
$router->post("/usuarios/{id}/editar", "Users:edit");           // Edita informações de um usuário
$router->post("/usuarios/{id}/deletar", "Users:delete");        // Exclui um usuário
$router->post("/usuarios/password", "Users:gereratePassword");  // Gera uma nova senha para o usuário
$router->post("/usuarios/turmas", "Users:loadClassrooms");      // Carrega turmas de uma escola específica

// Perfil
$router->get("/perfil", "Profile:index");                        // Página de perfil do usuário logado
$router->post("/perfil/atualizar-nome", "Profile:updateName");   // Atualiza o nome do usuário
$router->post("/perfil/atualizar-senha", "Profile:updatePassword"); // Atualiza a senha do usuário
$router->post("/perfil/atualizar-foto", "Profile:updatePhoto");  // Atualiza a foto de perfil
$router->post("/perfil/remover-foto", "Profile:removePhoto");    // Remove a foto de perfil

// Escolas
$router->get("/escolas", "Schools:list");                       // Lista todas as escolas
$router->post("/escolas/criar", "Schools:create");               // Cria nova escola
$router->post("/escolas/{id}/carregar", "Schools:load");         // Carrega dados de uma escola específica
$router->post("/escolas/{id}/editar", "Schools:edit");           // Edita informações de uma escola
$router->post("/escolas/{id}/deletar", "Schools:delete");        // Exclui uma escola

// Licenças
$router->get("/licencas", "Licenses:list");                      // Lista todas as licenças
$router->post("/licencas/criar", "Licenses:create");              // Cria nova licença
$router->post("/licencas/{id}/carregar", "Licenses:load");        // Carrega dados de uma licença específica
$router->post("/licencas/{id}/editar", "Licenses:edit");          // Edita informações de uma licença
$router->post("/licencas/{id}/deletar", "Licenses:delete");       // Exclui uma licença

// Planos
$router->get("/planos", "Plans:list");                           // Lista todos os planos
$router->post("/planos/criar", "Plans:create");                   // Cria novo plano
$router->post("/planos/{id}/carregar", "Plans:load");             // Carrega dados de um plano específico
$router->post("/planos/{id}/editar", "Plans:edit");               // Edita informações de um plano
$router->post("/planos/{id}/deletar", "Plans:delete");            // Exclui um plano

// Módulos
$router->get("/modulos", "Modules:list");                         // Lista todos os módulos
$router->post("/modulos/criar", "Modules:create");                 // Cria novo módulo
$router->post("/modulos/{id}/carregar", "Modules:load");           // Carrega dados de um módulo específico
$router->post("/modulos/{id}/editar", "Modules:edit");             // Edita informações de um módulo
$router->post("/modulos/{id}/deletar", "Modules:delete");          // Exclui um módulo

// Aulas
$router->get("/aulas", "Lessons:list");                           // Lista todas as aulas
$router->post("/aulas/criar", "Lessons:create");                   // Cria nova aula
$router->post("/aulas/{id}/carregar", "Lessons:load");             // Carrega dados de uma aula específica
$router->post("/aulas/{id}/editar", "Lessons:edit");               // Edita informações de uma aula
$router->post("/aulas/{id}/deletar", "Lessons:delete");            // Exclui uma aula
$router->post("/aulas/{id}/reordenar", "Lessons:reorder");         // Reordena a posição das aulas

// Dinâmicas
$router->get("/dinamicas", "Dynamics:list");                       // Lista todas as dinâmicas
$router->post("/dinamicas/criar", "Dynamics:create");              // Cria nova dinâmica
$router->post("/dinamicas/{id}/carregar", "Dynamics:load");        // Carrega dados de uma dinâmica específica
$router->post("/dinamicas/{id}/editar", "Dynamics:edit");          // Edita informações de uma dinâmica
$router->post("/dinamicas/{id}/deletar", "Dynamics:delete");       // Exclui uma dinâmica

// Testes
$router->get("/testes", "Tests:list");                            // Lista todos os testes
$router->post("/testes/criar", "Tests:create");                    // Cria novo teste
$router->post("/testes/{id}/carregar", "Tests:load");              // Carrega dados de um teste específico
$router->post("/testes/{id}/editar", "Tests:edit");                // Edita informações de um teste
$router->post("/testes/{id}/deletar", "Tests:delete");             // Exclui um teste

// Relatórios
$router->get("/relatorios", "Reports:list");                       // Lista todos os relatórios
$router->post("/relatorios/criar", "Reports:create");               // Cria novo relatório
$router->post("/relatorios/{id}/editar", "Reports:edit");           // Edita informações de um relatório
$router->post("/relatorios/{id}/deletar", "Reports:delete");        // Exclui um relatório

// Suporte
$router->get("/suporte", "SupportTickets:list");                   // Lista todos os tickets de suporte
$router->get("/suporte/{id}", "SupportTickets:load");              // Carrega informações de um ticket específico
$router->post("/suporte/criar", "SupportTickets:create");           // Cria novo ticket de suporte
$router->post("/suporte/{id}/editar", "SupportTickets:edit");       // Edita ticket existente
$router->post("/suporte/{id}/deletar", "SupportTickets:delete");    // Exclui ticket de suporte
$router->post("/suporte/{id}/mensagem", "SupportTickets:addMessage"); // Adiciona mensagem em um ticket
$router->post("/suporte/{id}/status", "SupportTickets:setStatus");    // Altera o status de um ticket

// Configurações
$router->get("/configuracoes", "Configurations:list");              // Lista todas as configurações
$router->post("/configuracoes/criar", "Configurations:create");      // Cria nova configuração
$router->post("/configuracoes/{id}/editar", "Configurations:edit");  // Edita configuração existente
$router->post("/configuracoes/{id}/deletar", "Configurations:delete"); // Exclui configuração

// Game Beabá Invest
$router->get("/game", "Game:assets");                                // Lista ativos do tabuleiro
$router->get("/game/historico", "Game:history");                     // Histórico de rendimentos
$router->post("/game/ativos/criar", "Game:createAsset");             // Cria novo ativo
$router->post("/game/ativos/{id}/carregar", "Game:loadAsset");       // Carrega dados de um ativo
$router->post("/game/ativos/{id}/editar", "Game:editAsset");         // Edita ativo existente
$router->post("/game/ativos/{id}/deletar", "Game:deleteAsset");      // Exclui ativo
$router->post("/game/fundos/{id}/carregar", "Game:loadFund");        // Carrega dados de um fundo
$router->post("/game/fundos/{id}/editar", "Game:editFund");          // Edita configuração de fundo


// AUTH
// ***************************************************************************************************
$router->namespace("Source\Controllers\Auth");
$router->group("admin");

// Login
$router->get("/login", "AuthAdmin:login");
$router->post("/login", "AuthAdmin:login");

// Logout
// $router->get("/logout", "AuthAdmin:logout");
$router->get("/sair", "AuthAdmin:logout");

// Recuperar senha
$router->get("/forget", "AuthAdmin:forget");
$router->post("/forget", "AuthAdmin:forget");

// Redefinir senha
$router->get("/reset", "AuthAdmin:reset");
$router->post("/reset", "AuthAdmin:reset");

// Termos de uso
// $router->get("/termos-de-uso", "AuthAdmin:terms");