<?php

namespace Source\Controllers\App;

use Source\Core\Cookie;

/**
 * Mesada Controller
 *
 * Gerencia conteúdo educativo sobre mesada como ferramenta de educação financeira.
 *
 * @package Source\Controllers\App
 */
class Mesada extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Index - Show mesada tip page
     *
     * Displays educational content about allowance (mesada) as a financial
     * education tool for parents.
     *
     * @return void
     */
    public function index(): void
    {
        try {
            // Prepare SEO
            $params = [];
            $params["head"] = $this->seo->render(
                CONF_SITE_NAME . " - Dica #1: Mesada",
                "Aprenda como usar a mesada como ferramenta de educação financeira infantil",
                url(),
                theme("/assets/images/share.jpg", CONF_VIEW_APP),
            );

            // Common variables
            $params["lgpd"] = Cookie::has($this->lgpd_key);
            $params["template"] = $this->template;
            $params["permissions"] = $this->permission;
            $params["user"] = $this->user;
            $params["message"] = flash();

            // Log access
            $this->logger->log("Mesada tip accessed", [
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
            ], "info");

            // Render view
            echo $this->view->render("dica-mesada", $params);

        } catch (\Exception $e) {
            $this->logger->log("Mesada tip loading error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar a dica de mesada. Tente novamente.");
            redirect("/app/pais");
        }
    }
}
