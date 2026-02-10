<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\License\ModelLicense;
use Source\Models\System\Plans\ModelPlans;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\Student\ModelStudent;

class Licenses extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de Licenças Ativas
     */
    public function list(?array $data): void
    {

        $licenses = (new ModelLicense())
            ->find()
            ->order("expires_at ASC")
            ->fetch(true);

        $licenses_data = [];
        if (!empty($licenses)) {
            foreach ($licenses as $license) {
                $license_data = $license->data();

                // Relacionar escola
                $school = (new ModelSchool())->findById($license->school_id);
                $license_data->school_name = $school ? $school->name : "—";

                $plan = (new ModelPlans())->findById($license->plan_id);
                $license_data->plan_name = $plan ? $plan->name : "—";
                $license_data->plan_price = $plan ? $plan->price : "—";
                $license_data->students = 
                    (new ModelSchoolUser())->find("school_id = :school_id", "school_id={$license->school_id}")->count() . "/" . $plan->students;

                $licenses_data[] = $license_data;
            }
        }

        $schools = (new ModelSchool())
            ->find()
            ->order("name ASC")
            ->fetch(true);

        $schools_data = [];
        if (!empty($schools)) {
            foreach ($schools as $school) {
                $school_data = $school->data();

                unset(
                    $school_data->created_at,
                    $school_data->updated_at
                );

                $schools_data[] = $school_data;
            }
        }

        $plans = (new ModelPlans())->find("status = :s", "s=" . ModelPlans::$STATUS_ACTIVE)->fetch(true);

        $plans_data = [];
        if (!empty($plans)) {
            foreach ($plans as $plan) {
                $plan_data = $plan->data();

                $plan_data->price = "R$ " . fmt_currency_br($plan_data->price);
                unset(
                    $plan_data->created_at,
                    $plan_data->updated_at,
                    $plan_data->status
                );

                $plans_data[] = $plan_data;
            }
        }

        $status_data = ModelPlans::getStatusList();


        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Licenças Ativas",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;
        $params["licenses"]    = $licenses_data;
        $params["schools"]     = $schools_data;
        $params["plans"]       = $plans_data;
        $params["status"]      = $status_data;
        $params["page"]        = "licenses";
        $params["app"]         = "licenses/list";
        $params["message"]     = flash();

        echo $this->view->render("licenses", $params);
    }

    /**
     * Carrega dados de uma licença específica (para edição ou exibição em formulário)
     *
     * @param array $data Deve conter o índice "id" da licença
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Sanitiza o parâmetro recebido (evita injeções)
        $license_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Se não houver ID válido, retorna erro em JSON
        if (!$license_id) {
            echo json_encode([
                "success" => false,
                "message" => "ID de licença inválido."
            ]);
            return;
        }

        // Busca a licença no banco pelo ID
        $license = (new ModelLicense())->findById($license_id);

        // Caso não encontre, retorna erro
        if (!$license) {
            echo json_encode([
                "success" => false,
                "message" => "Licença não encontrada."
            ]);
            return;
        }

        // Converte para objeto de dados
        $license_data = $license->data();

        // Relaciona o nome da escola vinculada
        $school = (new ModelSchool())->findById($license->school_id);
        $license_data->school_name = $school ? $school->name : "—";

        // Retorna os dados em JSON
        echo json_encode([
            "success" => true,
            "data"    => $license_data
        ]);
    }

    /**
     * create licença
     */
    public function create(array $data): void
    {
        
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $validation = ModelLicense::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        /** @var ModelLicense $license */
        $license = (new ModelLicense())->bootstrap(
            $data["school_id"],
            $data["plan_id"],
            $data["status"],
            $data["start_at"]
        );

        if (!$license->save()) {
            echo json_encode([
                "success" => false,
                "message" => $license->message()->getText()
            ]);
            return;
        }

        echo json_encode([
            "success" => true,
            "message" => "Licença salva com sucesso!"
        ]);
    }

    /**
     * edit function
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        // Sanitiza dados recebidos
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        // Valida ID
        $license_id = filter_var($data["id"], FILTER_VALIDATE_INT);
        $license = (new ModelLicense())->findById($license_id);

        if (!$license) {
            echo json_encode(["message" => "Licença não encontrada"]);
            return;
        }

        // Valida dados de entrada
        $validation = ModelLicense::validateData($data, "update");
        if ($validation) {
            echo json_encode(["message" => $validation]);
            return;
        }

        // Atualiza campos
        $license->school_id = $data["school_id"];
        $license->plan_id   = $data["plan_id"];
        $license->status    = $data["status"];
        $license->start_at  = $data["start_at"];

        // Salva e trata falha
        if (!$license->save()) {
            echo json_encode(["message" => $license->message()->getText()]);
            return;
        }

        // Sucesso
        $this->message->success("Licença atualizada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }


    /**
     * Excluir licença
     */
    public function delete(array $data): void
    {
        $license_id = filter_var($data["id"], FILTER_VALIDATE_INT);
        $license = (new ModelLicense())->findById($license_id);

        if (!$license) {
            echo json_encode([
                "success" => false,
                "message" => "Licença não encontrada."
            ]);
            return;
        }

        $license->destroy();

        echo json_encode([
            "success" => true,
            "message" => "Licença excluída com sucesso!"
        ]);
    }
}
