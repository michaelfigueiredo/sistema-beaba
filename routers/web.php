<?php

/******************************************************************
 * WEB ROUTES
 ******************************************************************/

$router->namespace("Source\Controllers\Web");
$router->group(null);

$router->get("", "Web:home");
$router->get("/", "Web:home");
// $router->get("/lp", "Web:home");

// Formulário de contato
$router->post("/enviar-contato", "Registration:sendContact");

