<?php

namespace Source\Controllers\Company;

class Missions extends Company
{
    // Construtor
    public function __construct()
    {
        parent::__construct();
    }

    // Index - Listagem de missões
    public function index(): void
    {
        // Missões fake
        $missions = [
            (object)[
                "id" => 1,
                "title" => "Missão: Completar 3 aulas",
                "reward_ds" => 100,
                "weekly" => true,
                "status" => "active",
                "created_at" => "2025-08-30 09:00:00"
            ],
            (object)[
                "id" => 2,
                "title" => "Missão: Realizar 1 prova",
                "reward_ds" => 150,
                "weekly" => false,
                "status" => "active",
                "created_at" => "2025-08-28 14:30:00"
            ],
            (object)[
                "id" => 3,
                "title" => "Missão: Estudar 5 horas",
                "reward_ds" => 200,
                "weekly" => true,
                "status" => "inactive",
                "created_at" => "2025-08-25 11:15:00"
            ]
        ];

        // SEO e parâmetros
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Missões",
            CONF_SITE_DESC,
            url("/company/missoes"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["page"] = "missions";
        $params["app"] = "missions/index";
        $params["menu"] = "missions"; // ativa menu lateral
        $params["message"] = flash();

        // Dados para view
        $params["missions"] = $missions;

        echo $this->view->render("missions", $params);
    }

    // Criar missão (fake)
    public function create(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (!$data || empty($data["title"]) || empty($data["reward_ds"])) {
            echo json_encode(["success" => false, "message" => "Preencha todos os campos obrigatórios."]);
            return;
        }

        // Aqui futuramente vamos persistir no banco
        echo json_encode([
            "success" => true,
            "message" => "Missão criada com sucesso!",
            "mission" => [
                "id" => rand(10, 99),
                "title" => $data["title"],
                "reward_ds" => (int)$data["reward_ds"],
                "weekly" => !empty($data["weekly"]),
                "status" => "active"
            ]
        ]);
    }

    // Editar missão (fake)
    public function edit(int $id): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (!$data) {
            echo json_encode(["success" => false, "message" => "Dados inválidos."]);
            return;
        }

        echo json_encode([
            "success" => true,
            "message" => "Missão {$id} atualizada!",
            "mission" => $data
        ]);
    }

    // Excluir missão (fake)
    public function delete(int $id): void
    {
        echo json_encode([
            "success" => true,
            "message" => "Missão {$id} excluída!"
        ]);
    }

    // Concluídas - acompanhamento
    public function completed(): void
    {
        // Fake: missões concluídas pelos alunos
        $completed = [
            (object)["student" => "Ana Souza", "mission" => "Completar 3 aulas", "date" => "2025-09-01"],
            (object)["student" => "Carlos Lima", "mission" => "Realizar 1 prova", "date" => "2025-08-30"],
            (object)["student" => "Fernanda Oliveira", "mission" => "Estudar 5 horas", "date" => "2025-08-29"],
        ];

        echo json_encode([
            "success" => true,
            "completed" => $completed
        ]);
    }
}
