<?php

namespace Source\Controllers\Error;

use Source\Core\Controller;

/**
 * Error class
 */
class Error extends Controller
{

    public function __construct()
    {
        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_ERROR . "/");
    }

    /**
     * error function
     *
     * @param array $data
     * @return void
     */
    public function error(array $data): void
    {

        $params = [];
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;

        $error = new \stdClass();

        switch ($data["errcode"]) {
            case "manutencao":
                $error->code = "Manutenção";
                $error->title = "Opsss! Esse conteúdo está indiponível.";
                $error->message = "Esse serviço está em manutenção, estamos trabalhando para melhorar nosso conteúdo.";
                $error->link_title = "Volte para home";
                $error->link = url();
                break;

            case "problemas":
                $error->code = "Problemas";
                $error->title = "Opsss! Estamos com problemas!";
                $error->message = "Nosso serviço está indisponível no momento, já estamos corrigindo e logo o serviços será normalizado.";
                $error->link_title = "Enviar e-mail";
                $error->link = "mailto:" . CONF_MAIL_SUPPORT;
                break;

            default:
                $error->code = $data["errcode"];
                $error->title = "Opsss! Conteúdo indisponível.";
                $error->message = "Sinto muito, mas o conteúdo que você tentou acessar foi removido ou está indisponível no momento.";
                $error->link_title = "Continue Navegando";
                $error->link = url_back();
                break;
        }


        $params["error"] = $error;

        $params["head"] = $this->seo->render(
            $params["error"]->code . " - " . $params["error"]->title,
            $params["error"]->message,
            url("/ops/{$params["error"]->code}"),
            theme("/assets/images/share.jpg"),
            false
        );

        echo $this->view->render("widgets/error", $params);
    }
}
