<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\Tests\ModelTest;
use Source\Models\System\Module\ModelModule;

/**
 * Controlador administrativo para gestão de "tests".
 * 
 * Rotas CRUD e listagem (com filtro opcional de módulo).
 * Todos os textos e comentários em PT-BR.
 */
class Tests extends Admin
{
    /**
     * Construtor padrão: aplica proteções do painel Admin.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de questões de teste (tabela com paginação/Datatables).
     * Aceita filtro opcional por ?module_id.
     *
     * @param array|null $data
     * @return void
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        $moduleId = isset($data["module_id"]) ? filter_var($data["module_id"], FILTER_VALIDATE_INT) : null;

        // Busca as questões (opcionalmente filtradas por módulo)
        $testModel = new ModelTest();
        if ($moduleId) {
            $tests = $testModel->find("module_id = :mid", "mid={$moduleId}")
                ->order("id ASC")
                ->fetch(true);
        } else {
            $tests = $testModel->find()
                ->order("id DESC")
                ->fetch(true);
        }

        // Carrega módulos ativos para filtro/combos
        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=" . ModelModule::$STATUS_ACTIVE)
            ->fetch(true);

        // Minimaliza payload de módulos para a UI
        $modulesData = [];
        if (!empty($modules)) {
            foreach ($modules as $module) {
                $m = $module->data();
                unset(
                    $m->track_id,
                    $m->bncc_objectives,
                    $m->status,
                    $m->created_at,
                    $m->updated_at,
                    $m->deleted_at
                );
                $modulesData[] = $m;
            }
        }

        // Cabeçalho SEO e parâmetros de view
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Testes",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["tests"] = $tests ?? [];
        $params["module_id"] = $moduleId;
        $params["modules"] = $modulesData;
        $params["page"] = "tests";
        $params["app"] = "tests/list";
        $params["message"] = flash();

        // View: "tests" (seguir padrão do projeto)
        echo $this->view->render("tests", $params);
    }

    /**
     * Carrega uma questão de teste por ID.
     *
     * @param array $data
     * @return void
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $testId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $test = (new ModelTest())->findById($testId);

        if (!$test) {
            echo json_encode(["error" => "Teste inválido"]);
            return;
        }

        $testData = $test->data();
        $testData->updated_at = date_fmt_br($testData->updated_at);

        // Decodifica answers para facilitar na UI
        $testData->answers = json_decode($testData->answers ?? "[]", true);

        // Esconde campos que a UI não precisa
        unset($testData->created_at);

        echo json_encode(["success" => true, "test" => $testData]);
    }

    /**
     * Cria uma nova questão de teste.
     * Espera receber: module_id, question, weight (opcional), answers (JSON string ou array).
     *
     * @param array $data
     * @return void
     */
    public function create(array $data): void
    {
        // Preserva o raw das respostas ANTES de sanitizar o resto
        $answersRaw = $data["answers"] ?? "";

        // Sanitiza demais campos; evita transformar aspas do JSON em entidades
        unset($data["answers"]);
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Converte respostas para array (corrige '&#34;' e aspas extras)
        $answers = $this->parseAnswersToArray($answersRaw);

        // Monta payload e valida
        $payload = [
            "module_id" => (int)($data["module_id"] ?? 0),
            "question"  => (string)($data["question"] ?? ""),
            "answers"   => $answers,
            "weight"    => isset($data["weight"]) ? (int)$data["weight"] : ModelTest::PESO_PADRAO
        ];

        $validation = ModelTest::validarDados($payload);
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        $test = (new ModelTest())->bootstrap(
            $payload["module_id"],
            $payload["question"],
            $payload["answers"],
            $payload["weight"]
        );

        if (!$test || !$test->save()) {
            echo json_encode(["error" => ($test ? $test->message()->getText() : "Falha ao criar teste")]);
            return;
        }

        $this->message->success("Teste criado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Atualiza uma questão de teste existente.
     */
    public function edit(array $data): void
    {
        // Preserva o raw de answers antes de sanitizar o resto
        $answersRaw = $data["answers"] ?? "";

        // Sanitiza demais campos
        unset($data["answers"]);
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!parent::csrfValidate($data)) {
            exit();
        }

        $testId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $test = (new ModelTest())->findById($testId);

        if (!$test) {
            echo json_encode(["error" => "Teste não encontrado"]);
            return;
        }

        // Converte respostas; se vazio, mantém as atuais
        $answers = $this->parseAnswersToArray($answersRaw);
        if (empty($answers)) {
            $answers = json_decode($test->answers ?? "[]", true) ?: [];
        }

        $payload = [
            "module_id" => (int)($data["module_id"] ?? $test->module_id),
            "question"  => (string)($data["question"] ?? $test->question),
            "answers"   => $answers,
            "weight"    => isset($data["weight"]) ? (int)$data["weight"] : (int)($test->weight ?? ModelTest::PESO_PADRAO)
        ];

        $validation = ModelTest::validarDados($payload);
        if ($validation) {
            echo json_encode(["error" => $validation]);
            return;
        }

        // Persiste
        $test->module_id = $payload["module_id"];
        $test->question  = $payload["question"];
        $test->weight    = $payload["weight"];
        $test->answers   = json_encode($payload["answers"], JSON_UNESCAPED_UNICODE);
        $test->slug      = str_slug($payload["question"]);

        if (!$test->save()) {
            echo json_encode(["error" => $test->message()->getText()]);
            return;
        }

        $this->message->success("Teste atualizado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Converte o campo answers (string/array) para array normalizado.
     * - Decodifica entidades HTML (&#34; -> ")
     * - Remove aspas extras no início/fim
     * - json_decode seguro
     */
    private function parseAnswersToArray($raw): array
    {
        // Se já vier array, retorna direto
        if (is_array($raw)) {
            return $raw;
        }

        $str = (string)$raw;

        // Decodifica entidades HTML (ENT_QUOTES inclui &#34; e &#039;)
        $str = html_entity_decode($str, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");

        // Remove quebras e espaços extremos
        $str = trim($str);

        // Remove aspas simples/dobras que "embrulham" toda a string
        if (
            (strlen($str) >= 2) &&
            (
                ($str[0] === '"' && substr($str, -1) === '"') ||
                ($str[0] === "'" && substr($str, -1) === "'")
            )
        ) {
            $str = substr($str, 1, -1);
        }

        // Decodifica JSON; se falhar, retorna array vazio
        $decoded = json_decode($str, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Exclui uma questão de teste por ID.
     *
     * @param array $data
     * @return void
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $testId = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $test = (new ModelTest())->findById($testId);

        if (!$test) {
            echo json_encode(["error" => "Teste não encontrado"]);
            return;
        }

        if (!$test->destroy()) {
            echo json_encode(["error" => "Falha ao excluir teste"]);
            return;
        }

        $this->message->success("Teste excluído com sucesso")->flash();
        echo json_encode(["success" => true]);
    }
}
