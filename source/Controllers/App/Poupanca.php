<?php

namespace Source\Controllers\App;

use Source\Core\Cookie;

/**
 * Poupanca Controller
 *
 * Gerencia conteúdo educativo sobre poupança como ferramenta de educação financeira.
 *
 * @package Source\Controllers\App
 */
class Poupanca extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Index - Show poupanca tip page
     *
     * Displays educational content about savings as a financial
     * education tool for parents and children.
     *
     * @return void
     */
    public function index(): void
    {
        try {
            // Prepare SEO
            $params = [];
            $params["head"] = $this->seo->render(
                CONF_SITE_NAME . " - Dica #2: Poupança",
                "Aprenda estratégias eficazes para cultivar o hábito de poupar em crianças",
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
            $this->logger->log("Poupanca tip accessed", [
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
            ], "info");

            // Render view
            echo $this->view->render("dica-poupanca", $params);

        } catch (\Exception $e) {
            $this->logger->log("Poupanca tip loading error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar a dica de poupança. Tente novamente.");
            redirect("/app/pais");
        }
    }
}
