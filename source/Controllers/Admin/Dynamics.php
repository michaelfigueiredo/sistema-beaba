<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Dynamic\ModelDynamic;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Module\ModelModule;

class Dynamics extends Admin
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Dynamics list (DataTables table).
     * Accepts optional ?lesson_id filter.
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        $lessonId = isset($data["lesson_id"]) ? filter_var($data["lesson_id"], FILTER_VALIDATE_INT) : null;

        // fetch dynamics (optionally filtered by lesson)
        $dynamicModel = new ModelDynamic();
        if ($lessonId) {
            $dynamics = $dynamicModel->find("lesson_id = :lid", "lid={$lessonId}")
                ->order("id DESC")
                ->fetch(true);
        } else {
            $dynamics = $dynamicModel->find()
                ->order("id DESC")
                ->fetch(true);
        }

        // Enriquecer dados com informações de aula e módulo
        if (!empty($dynamics)) {
            foreach ($dynamics as $dynamic) {
                $lesson = (new ModelLesson())->findById($dynamic->lesson_id);
                if ($lesson) {
                    $dynamic->lesson_title = $lesson->title;
                    $module = (new ModelModule())->findById($lesson->module_id);
                    if ($module) {
                        $dynamic->module_title = $module->title;
                    }
                }
            }
        }

        $lessons = (new ModelLesson())
            ->find()
            ->order("id DESC")
            ->fetch(true);

        $lessons_data = [];
        if(!empty($lessons)){
            foreach ($lessons as $lesson) {
                $lesson_data = $lesson->data();

                // Buscar módulo da aula
                $module = (new ModelModule())->findById($lesson->module_id);
                if ($module) {
                    $lesson_data->module_title = $module->title;
                }

                unset(
                    $lesson_data->description,
                    $lesson_data->video_url,
                    $lesson_data->pdf_url,
                    $lesson_data->created_at,
                    $lesson_data->updated_at,
                    $lesson_data->deleted_at
                );

                $lessons_data[] = $lesson_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Dinâmicas",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["dynamics"] = $dynamics ?? [];
        $params["lesson_id"] = $lessonId;
        $params["lessons"] = $lessons_data;
        $params["page"] = "dynamics";
        $params["app"] = "dynamics/list";
        $params["message"] = flash();

        echo $this->view->render("dynamics", $params);
    }

    /**
     * Load one dynamic by ID.
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $dynamicId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $dynamic = (new ModelDynamic())->findById($dynamicId);

        if (!$dynamic) {
            echo json_encode(["error" => "Dinâmica inválida"]);
            return;
        }

        $dynamicData = $dynamic->data();
        $dynamicData->updated_at = date_fmt_br($dynamicData->updated_at);

        // hide fields not needed by UI
        unset(
            $dynamicData->created_at
        );

        echo json_encode(["success" => true, "dynamic" => $dynamicData]);
    }

    /**
     * Create a new dynamic.
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {
        // Preserva o conteúdo HTML antes de sanitizar
        $htmlContent = $data["content"] ?? "";

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Restaura o conteúdo HTML (não sanitizado)
        $data["content"] = $htmlContent;

        $validation = ModelDynamic::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $dynamic = (new ModelDynamic())->bootstrap(
            (int)$data["lesson_id"],
            (string)$data["title"],
            (string)$data["content"],
            $data["status"] ?? ModelDynamic::$STATUS_ACTIVE
        );

        if (!$dynamic || !$dynamic->save()) {
            echo json_encode(["error" => ($dynamic ? $dynamic->message()->getText() : "Falha ao criar dinâmica")]);
            return;
        }

        $this->message->success("Dinâmica criada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Update an existing dynamic.
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        // Preserva o conteúdo HTML antes de sanitizar
        $htmlContent = $data["content"] ?? "";

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Restaura o conteúdo HTML (não sanitizado)
        $data["content"] = $htmlContent;

        $dynamicId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $dynamic = (new ModelDynamic())->findById($dynamicId);

        if (!$dynamic) {
            echo json_encode(["error" => "Dinâmica não encontrada"]);
            return;
        }

        $validation = ModelDynamic::validateData($data, "update");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $dynamic->lesson_id = (int)$data["lesson_id"];
        $dynamic->title     = (string)$data["title"];
        $dynamic->content   = (string)$data["content"];
        $dynamic->status    = $data["status"] ?? ModelDynamic::$STATUS_ACTIVE;

        if (!$dynamic->save()) {
            echo json_encode(["error" => $dynamic->message()->getText()]);
            return;
        }

        $this->message->success("Dinâmica atualizada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Delete a dynamic by ID.
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $dynamicId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $dynamic = (new ModelDynamic())->findById($dynamicId);

        if (!$dynamic) {
            echo json_encode(["error" => "Dinâmica não encontrada"]);
            return;
        }

        if (!$dynamic->destroy()) {
            echo json_encode(["error" => "Falha ao excluir dinâmica"]);
            return;
        }

        $this->message->success("Dinâmica excluída com sucesso")->flash();
        echo json_encode(["success" => true]);
    }
}
