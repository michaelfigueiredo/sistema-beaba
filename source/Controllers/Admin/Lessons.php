<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Module\ModelModule;

class Lessons extends Admin
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lessons list (DataTables table).
     * Accepts optional ?module_id filter.
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        $moduleId = isset($data["module_id"]) ? filter_var($data["module_id"], FILTER_VALIDATE_INT) : null;

        // fetch lessons (optionally filtered by module)
        $lessonModel = new ModelLesson();
        if ($moduleId) {
            $lessons = $lessonModel->find("module_id = :mid", "mid={$moduleId}")
                ->order("ord ASC, id ASC")
                ->fetch(true);
        } else {
            $lessons = $lessonModel->find()
                ->order("ord DESC")
                ->fetch(true);
        }

        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=" . ModelModule::$STATUS_ACTIVE)
            ->fetch(true);

        $modules_data = [];
        if(!empty($modules)){
            foreach ($modules as $module) {
                $module_data = $module->data();
                unset(
                    $module_data->track_id,
                    $module_data->bncc_objectives,
                    $module_data->status,
                    $module_data->created_at,
                    $module_data->updated_at,
                    $module_data->deleted_at
                );

                $modules_data[] = $module_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Aulas",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["lessons"] = $lessons ?? [];
        $params["module_id"] = $moduleId;
        $params["modules"] = $modules_data;
        $params["page"] = "lessons";
        $params["app"] = "lessons/list";
        $params["message"] = flash();

        echo $this->view->render("lessons", $params);
    }

    /**
     * Load one lesson by ID.
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $lessonId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $lesson = (new ModelLesson())->findById($lessonId);

        if (!$lesson) {
            echo json_encode(["error" => "Aula inválida"]);
            return;
        }

        $lessonData = $lesson->data();
        $lessonData->updated_at = date_fmt_br($lessonData->updated_at);

        // hide fields not needed by UI
        unset(
            $lessonData->created_at
        );

        echo json_encode(["success" => true, "lesson" => $lessonData]);
    }

    /**
     * Create a new lesson.
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $validation = ModelLesson::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $lesson = (new ModelLesson())->bootstrap(
            (int)$data["module_id"],
            (string)$data["title"],
            (string)$data["description"],
            $data["video_url"] ?? null,
            $data["pdf_url"] ?? null,
            isset($data["ord"]) ? (int)$data["ord"] : null,
            $data["reward"] ?? null
        );

        if (!$lesson || !$lesson->save()) {
            echo json_encode(["error" => ($lesson ? $lesson->message()->getText() : "Falha ao criar aula")]);
            return;
        }

        $this->message->success("Aula criada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Update an existing lesson.
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $lessonId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $lesson = (new ModelLesson())->findById($lessonId);

        if (!$lesson) {
            echo json_encode(["error" => "Aula não encontrada"]);
            return;
        }

        $validation = ModelLesson::validateData($data, "update");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $lesson->module_id = (int)$data["module_id"];
        $lesson->title = (string)$data["title"];
        $lesson->slug = str_slug((string)$data["title"]);
        $lesson->description = (string)$data["description"];
        $lesson->video_url = $data["video_url"] ?? null;
        $lesson->pdf_url = $data["pdf_url"] ?? null;
        
        $lesson->reward = $data["reward"] ?? null;
        if (isset($data["ord"])) {
            $lesson->ord = (int)$data["ord"];
        }

        if (!$lesson->save()) {
            echo json_encode(["error" => $lesson->message()->getText()]);
            return;
        }

        $this->message->success("Aula atualizada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Delete a lesson by ID.
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $lessonId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $lesson = (new ModelLesson())->findById($lessonId);

        if (!$lesson) {
            echo json_encode(["error" => "Aula não encontrada"]);
            return;
        }

        if (!$lesson->destroy()) {
            echo json_encode(["error" => "Falha ao excluir aula"]);
            return;
        }

        $this->message->success("Aula excluída com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Reorder lesson inside its module.
     *
     * @param array $data
     * @return void
     */
    public function reorder(array $data): void
    {

        $lessonId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $newOrd = filter_var($data["ord"] ?? null, FILTER_VALIDATE_INT);

        $lesson = (new ModelLesson())->findById($lessonId);
        if (!$lesson) {
            echo json_encode(["error" => "Aula não encontrada"]);
            return;
        }

        if ($newOrd === false || $newOrd < 0) {
            echo json_encode(["error" => "Ordem inválida"]);
            return;
        }

        if (!$lesson->moveToOrder((int)$newOrd)) {
            echo json_encode(["error" => $lesson->message()->getText()]);
            return;
        }

        $this->message->success("Ordem atualizada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }
}


