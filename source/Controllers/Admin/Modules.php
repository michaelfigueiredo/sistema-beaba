<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Track\ModelTrack;

class Modules extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de módulos (DataTables).
     * Aceita filtro opcional ?track_id.
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        $trackId = isset($data["track_id"]) ? filter_var($data["track_id"], FILTER_VALIDATE_INT) : null;

        // busca módulos (opcionalmente filtrados por trilha)
        $moduleModel = new ModelModule();
        if ($trackId) {
            $modules = $moduleModel->find("track_id = :tid", "tid={$trackId}")
                ->order("id ASC")
                ->fetch(true);
        } else {
            $modules = $moduleModel->find()
                ->order("created_at DESC")
                ->fetch(true);
        }

        $modules_data = [];
        if(!empty($modules)){
            foreach ($modules as $module) {
                $module_data = $module->data();
                unset(
                    $module_data->deleted_at
                );
                
                if(!empty($module_data->track_id)){
                    $module_data->track = (new ModelTrack())->findById($module_data->track_id)->name;
                } else {
                    $module_data->track = "";
                }

                $modules_data[] = $module_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Módulos",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["modules"] = $modules_data;
        $params["track_id"] = $trackId;
        $params["page"] = "modules";
        $params["app"] = "modules/list";
        $params["message"] = flash();

        echo $this->view->render("modules", $params);
    }

    /**
     * Carrega um módulo pelo ID.
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $moduleId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $module = (new ModelModule())->findById($moduleId);

        if (!$module) {
            echo json_encode(["error" => "Módulo inválido"]);
            return;
        }

        $moduleData = $module->data();
        $moduleData->updated_at = date_fmt_br($moduleData->updated_at);

        // oculta campos não utilizados na UI
        unset(
            $moduleData->created_at
        );

        echo json_encode(["success" => true, "module" => $moduleData]);
    }

    /**
     * Cria um novo módulo.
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

        $validation = ModelModule::validarDados($data, "insert");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $module = (new ModelModule())->bootstrap(
            $data["track_id"] ?? 1,
            (string)$data["title"],
            (int)$data["ordination"],
            (string)$data["reward"],
            $data["bncc_objectives"] ?? null
        );

        if (!$module || !$module->save()) {
            echo json_encode(["error" => ($module ? $module->message()->getText() : "Falha ao criar módulo")]);
            return;
        }

        $this->message->success("Módulo criado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Atualiza um módulo existente.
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

        $moduleId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $module = (new ModelModule())->findById($moduleId);
        if (!$module) {
            echo json_encode(["error" => "Módulo não encontrado"]);
            return;
        }

        $validation = ModelModule::validarDados($data, "update");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $module->track_id = $data["track_id"] ?? 1;
        $module->title = (string)$data["title"];
        $module->slug = str_slug((string)$data["title"]);
        $module->reward = (string)$data["reward"] ?? 0;
        $module->ordination = (int)$data["ordination"];
        $module->bncc_objectives = $data["bncc_objectives"] ?? null;

        if (!$module->save()) {
            echo json_encode(["error" => $module->message()->getText()]);
            return;
        }

        $this->message->success("Módulo atualizado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Exclui um módulo pelo ID.
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $moduleId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $module = (new ModelModule())->findById($moduleId);

        if (!$module) {
            echo json_encode(["error" => "Módulo não encontrado"]);
            return;
        }

        if (!$module->destroy()) {
            echo json_encode(["error" => "Falha ao excluir módulo"]);
            return;
        }

        $this->message->success("Módulo excluído com sucesso")->flash();
        echo json_encode(["success" => true]);
    }
}
