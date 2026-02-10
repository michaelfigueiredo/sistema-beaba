<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\School\ModelSchool;

class Schools extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista todas as escolas
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $schools = (new ModelSchool())
            ->order("created_at DESC")
            ->find()
            ->fetch(true);

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Escolas",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"]       = Cookie::has($this->lgpd_key);
        $params["template"]   = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]       = $this->user;
        $params["schools"]    = $schools ?? [];
        $params["page"]       = "schools";
        $params["app"]        = "schools/list";
        $params["message"]    = flash();

        echo $this->view->render("schools", $params);
    }

    /**
     * load function
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $school_id = filter_var($data["id"], FILTER_VALIDATE_INT);
        $school = (new ModelSchool())->findById($school_id);

        if (!$school) {
            echo json_encode(["error" => "Escola inválida"]);
            return;
        }

        $school_data = $school->data();
        $school_data->updated_at = date_fmt_br($school_data->updated_at);

        unset(
            $school_data->created_at
        );

        echo json_encode([
            "success" => true,
            "school"  => $school_data
        ]);
    }

    /**
     * Criação de escola
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $school = (new ModelSchool())->bootstrap(
            $data["name"]
        );

        if (!$school || !$school->save()) {
            echo json_encode(["error" => $school->message()->getText()]);
            exit();
        }

        echo json_encode(["success" => true, "message" => "Escola cadastrada com sucesso"]);
    }

    /**
     * Atualização de escola
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $school_id = filter_var($data["id"], FILTER_VALIDATE_INT);

        $school = (new ModelSchool())->findById($school_id);
        if (empty($school)) {
            $this->message->warning("Nenhuma escola encontrada")->flash();
            echo json_encode(["reload" => true]);
            exit();
        }

        $school->name = $data["name"];
        $school->save();

        echo json_encode(["success" => true, "message" => "Escola atualizada com sucesso"]);
    }

    /**
     * Exclusão de escola
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $school_id = filter_var($data["id"], FILTER_VALIDATE_INT);
        $school = (new ModelSchool())->findById($school_id);

        if (empty($school)) {
            echo json_encode(["error" => "Escola não encontrada"]);
            exit();
        }

        if (!$school->destroy()) {
            echo json_encode(["error" => "Erro ao excluir a escola"]);
            exit();
        }

        echo json_encode(["success" => true, "message" => "Escola excluida com sucesso"]);
    }
}
