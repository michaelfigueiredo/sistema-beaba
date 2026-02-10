<?php

namespace Source\Controllers\App;

use Source\Core\Cookie;

/**
 * Parents Controller
 *
 * Gerencia conteúdo educativo para pais sobre educação financeira infantil.
 *
 * @package Source\Controllers\App
 */
class Parents extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Index - Show parents area page
     *
     * Displays educational content for parents about helping children
     * with financial education.
     *
     * @return void
     */
    public function index(): void
    {
        try {
            // Prepare SEO
            $params = [];
            $params["head"] = $this->seo->render(
                CONF_SITE_NAME . " - Área dos Pais",
                "Conteúdo focado em como os pais podem ajudar na jornada de educação financeira",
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
            $this->logger->log("Parents area accessed", [
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
            ], "info");

            // Render view
            echo $this->view->render("pais", $params);

        } catch (\Exception $e) {
            $this->logger->log("Parents area loading error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar a área dos pais. Tente novamente.");
            redirect("/app");
        }
    }
}
