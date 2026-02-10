<?php
require __DIR__ . "/../vendor/autoload.php";

use Source\Core\View;
use Source\Support\Email;

$view_confirm = new View(__DIR__ . "/../shared/views/email");
$message = $view_confirm->render("forget", [
    "first_name" => "Michael Teste",
    "forget_link" => url("/alterar-senha"),
]);

$email = (new Email())->bootstrap(
    "Recupere sua senha no " . CONF_SITE_NAME,
    $message,
    "fig.michael@gmail.com",
    "Michael Teste"
)->send();


var_dump($email);