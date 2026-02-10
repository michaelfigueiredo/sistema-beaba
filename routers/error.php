<?php 

/******************************************************************
 * ERROR ROUTES
 ******************************************************************/

$router->group("ops");
$router->namespace("Source\Controllers\Error");
$router->get("/{errcode}", "Error:error");
