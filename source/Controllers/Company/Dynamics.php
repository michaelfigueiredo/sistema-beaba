<?php

namespace Source\Controllers\Company;

use Source\Models\System\Dynamic\ModelDynamic;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Module\ModelModule;

class Dynamics extends Company
{
    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de dinâmicas
     *
     * @return void
     */
    public function list(): void
    {
        // Buscar dinâmicas ativas
        $dynamicsData = (new ModelDynamic())
            ->find("status = :status", "status=" . ModelDynamic::$STATUS_ACTIVE)
            ->order("id DESC")
            ->fetch(true);

        $dynamics = [];
        if (!empty($dynamicsData)) {
            foreach ($dynamicsData as $dynamic) {
                $data = $dynamic->data();

                // Buscar informações da aula
                $lesson = (new ModelLesson())->findById($data->lesson_id);
                if ($lesson) {
                    $data->lesson_title = $lesson->title;

                    // Buscar informações do módulo
                    $module = (new ModelModule())->findById($lesson->module_id);
                    if ($module) {
                        $data->module_title = $module->title;
                    }
                }

                $dynamics[] = $data;
            }
        }

        $lessons = (new ModelLesson())
            ->find()
            ->order("id DESC")
            ->fetch(true);

        // SEO e parâmetros
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Dinâmicas",
            CONF_SITE_DESC,
            url("/painel/dinamicas"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["page"] = "dynamics";
        $params["app"] = "dynamics/list";
        $params["menu"] = "dynamics";
        $params["message"] = flash();
        $params["dynamics"] = $dynamics;
        $params["lessons"] = $lessons ?? [];

        echo $this->view->render("dynamics", $params);
    }

    /**
     * Visualização de uma dinâmica específica
     *
     * @param array $data
     * @return void
     */
    public function view(array $data): void
    {
        $dynamicId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$dynamicId) {
            flash("error", "Dinâmica inválida.");
            redirect("/painel/dinamicas");
            return;
        }

        $dynamic = (new ModelDynamic())->findById($dynamicId);

        if (!$dynamic) {
            flash("error", "Dinâmica não encontrada.");
            redirect("/painel/dinamicas");
            return;
        }

        // Buscar informações da aula
        $lesson = null;
        $module = null;

        if ($dynamic->lesson_id) {
            $lesson = (new ModelLesson())->findById($dynamic->lesson_id);

            if ($lesson && $lesson->module_id) {
                $module = (new ModelModule())->findById($lesson->module_id);
            }
        }

        // SEO e parâmetros
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - " . $dynamic->title,
            strip_tags(mb_substr($dynamic->content ?? "", 0, 160)),
            url("/painel/dinamicas/{$dynamicId}"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["page"] = "dynamic-view";
        $params["app"] = "dynamics/view";
        $params["menu"] = "dynamics";
        $params["message"] = flash();
        $params["dynamic"] = $dynamic->data();
        $params["lesson"] = $lesson ? $lesson->data() : null;
        $params["module"] = $module ? $module->data() : null;

        echo $this->view->render("dynamic-view", $params);
    }

    /**
     * Buscar detalhes de uma dinâmica (AJAX)
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $dynamicId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$dynamicId) {
            echo json_encode(["success" => false, "message" => "Dinâmica inválida."]);
            return;
        }

        $dynamic = (new ModelDynamic())->findById($dynamicId);

        if (!$dynamic) {
            echo json_encode(["success" => false, "message" => "Dinâmica não encontrada."]);
            return;
        }

        $dynamicData = $dynamic->data();

        // Buscar informações da aula
        $lesson = (new ModelLesson())->findById($dynamic->lesson_id);
        if ($lesson) {
            $dynamicData->lesson_title = $lesson->title;

            // Buscar informações do módulo
            $module = (new ModelModule())->findById($lesson->module_id);
            if ($module) {
                $dynamicData->module_title = $module->title;
            }
        }

        echo json_encode([
            "success" => true,
            "dynamic" => $dynamicData
        ]);
    }
}
