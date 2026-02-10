<?php

declare(strict_types=1);

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Plans\ModelPlans;

/**
 * Class Plans
 *
 * Controlador administrativo para CRUD de Planos.
 * Mantém o mesmo padrão do controlador Users (views, SEO, LGPD, JSON em ações de escrita).
 */
class Plans extends Admin
{
    /**
     * Construtor padrão chamando o Admin.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de planos (compatível com DataTables).
     *
     * @param array<string,mixed>|null $data
     * @return void
     */
    public function list(?array $data): void
    {

        // Sanitização básica de filtros
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca todos os planos; ordena por criação (mais recentes primeiro)
        $plans = (new ModelPlans())
            ->find()
            ->fetch(true);

        $plans_data = [];
        foreach ($plans as $plan) {
            $plan_data = $plan->data();
            $plan_data->status = ModelPlans::getStatusList()[$plan_data->status ?? "inactive"];

            unset(
                $plan_data->updated_at,
                $plan_data->created_at
            );

            $plans_data[] = $plan_data;
        }

        $status_list = ModelPlans::getStatusList();

        // Montagem de parâmetros padrão da view (SEO, LGPD e contexto do admin)
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Planos",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;
        $params["plans"]       = $plans_data;
        $params["status_list"] = $status_list;
        $params["page"]        = "plans";
        $params["app"]         = "plans/list";
        $params["message"]     = flash();

        // Renderiza a tela "plans" (mesma convenção de users)
        echo $this->view->render("plans", $params);
    }

    /**
     * Carrega um plano para edição (utilizado por modal/form via AJAX).
     *
     * @param array<string,mixed> $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $planId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $plan   = (new ModelPlans())->findById((int)$planId);

        if (!$plan) {
            echo json_encode(["error" => "Plano inválido"]);
            return;
        }

        // Ajuste de formatação antes de retornar ao front
        $planData = $plan->data();
        if (!empty($planData->updated_at)) {
            $planData->updated_at = date_fmt_br($planData->updated_at);
        }

        // Oculta colunas que não precisam ir para o formulário
        unset($planData->created_at);

        // Formata preço em pt-BR para exibição
        if (isset($planData->price)) {
            $planData->price = number_format((float)$planData->price, 2, ",", ".");
        }

        echo json_encode(["success" => true, "plan" => $planData]);
    }

    /**
     * Criação de plano (POST via AJAX).
     *
     * @param array<string,mixed> $data
     * @return void
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Validação de CSRF obrigatória
        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Validação de negócio e formato
        $validation = $this->validateData($data, "insert");
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        // Regra de unicidade por nome
        $exists = (new ModelPlans())->find("name = :n", "n={$data["name"]}")->count() > 0;
        if ($exists) {
            echo json_encode(["error" => "Já existe um plano com esse nome."]);
            return;
        }

        // Criação com normalização de preço feita no Model
        $plan = (new ModelPlans())->bootstrap(
            $data["name"],
            $data["price"] ?? "0",
            (int)$data["students"],
            $data["status"],
        );

        if (!$plan || !$plan->save()) {
            echo json_encode(["error" => $plan->message()->getText()]);
            return;
        }

        echo json_encode(["success" => true, "message" => "Plano criado com sucesso"]);
    }

    /**
     * Atualização de plano (POST via AJAX).
     *
     * @param array<string,mixed> $data
     * @return void
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Validação de CSRF obrigatória
        if (!parent::csrfValidate($data)) {
            exit();
        }

        $planId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $plan   = (new ModelPlans())->findById((int)$planId);

        if (!$plan) {
            echo json_encode(["error" => "Plano não encontrado"]);
            return;
        }

        // Unicidade por nome (desconsiderando o próprio registro)
        /** @var $exists bool */
        $exists = (new ModelPlans())
            ->find("name = :n AND id != :i", "n={$data["name"]}&i={$planId}")
            ->count() > 0;

        if ($exists) {
            echo json_encode(["error" => "Já existe um plano com esse nome."]);
            return;
        }

        // Atribuições seguras; preço será normalizado internamente
        $plan->name = $data["name"];
        $plan->setPrice($data["price"]);
        $plan->students = (int)$data["students"];
        $plan->status = $data["status"] ?? ModelPlans::$STATUS_PLANS_INACTIVE;

        if (!$plan->save()) {
            echo json_encode(["error" => $plan->message()->getText()]);
            return;
        }

        echo json_encode(["success" => true, "message" => "Plano atualizado com sucesso"]);
    }

    /**
     * Exclusão de plano (POST via AJAX).
     *
     * @param array<string,mixed> $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $planId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $plan   = (new ModelPlans())->findById((int)$planId);

        if (!$plan) {
            echo json_encode(["error" => "Plano não encontrado"]);
            return;
        }

        // Exclusão segura utilizando o Model
        if (!$plan->destroy()) {
            echo json_encode(["error" => "Falha ao excluir plano"]);
            return;
        }

        echo json_encode(["reload" => true, "message" => "Plano excluído com sucesso"]);
    }

    /**
     * Validação de dados de entrada para insert/update.
     *
     * @param array<string,mixed> $data
     * @param "insert"|"update" $mode
     * @return string Mensagem de erro, ou vazio se válido.
     */
    private function validateData(array $data, string $mode): string
    {
        $name  = trim((string)($data["name"] ?? ""));
        $price = (string)($data["price"] ?? "");

        if ($mode === "update") {
            $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                return "ID inválido.";
            }
        }

        if ($name === "") {
            return "O nome é obrigatório.";
        }

        if (mb_strlen($name) > 100) {
            return "O nome deve conter no máximo 100 caracteres.";
        }

        // Aceita "1.234,56" ou "1234.56"; converte para ponto decimal e valida
        $numeric = str_replace(['.', ','], ['', '.'], $price);
        if ($numeric === "" || !is_numeric($numeric)) {
            return "O preço deve ser numérico.";
        }

        if ((float)$numeric < 0) {
            return "O preço não pode ser negativo.";
        }

        return "";
    }
}
