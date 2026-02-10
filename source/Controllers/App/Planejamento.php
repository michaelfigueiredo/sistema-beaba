<?php

namespace Source\Controllers\App;

use Source\Core\Cookie;

/**
 * Planejamento Controller
 *
 * Gerencia conteúdo educativo sobre planejamento financeiro para crianças.
 *
 * @package Source\Controllers\App
 */
class Planejamento extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Index - Show planejamento tip page
     *
     * Displays educational content about financial planning and goal setting
     * for parents and children.
     *
     * @return void
     */
    public function index(): void
    {
        try {
            // Prepare SEO
            $params = [];
            $params["head"] = $this->seo->render(
                CONF_SITE_NAME . " - Dica #3: Planejamento",
                "Aprenda a estabelecer objetivos financeiros com suas crianças",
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
            $this->logger->log("Planejamento tip accessed", [
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
            ], "info");

            // Render view
            echo $this->view->render("dica-planejamento", $params);

        } catch (\Exception $e) {
            $this->logger->log("Planejamento tip loading error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar a dica de planejamento. Tente novamente.");
            redirect("/app/pais");
        }
    }
}
