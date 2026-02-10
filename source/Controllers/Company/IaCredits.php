<?php

namespace Source\Controllers\Company;

class IaCredits extends Company
{
    // Construtor
    public function __construct()
    {
        parent::__construct();
    }

    // Index - Gestão de créditos IA
    public function index(): void
    {
        // Saldo fake
        $balance = 1340;

        // Alunos fake para selecionar no modal
        $students = [
            (object)["id" => 1, "name" => "Ana Souza"],
            (object)["id" => 2, "name" => "Carlos Lima"],
            (object)["id" => 3, "name" => "Fernanda Oliveira"],
            (object)["id" => 4, "name" => "João Pedro"]
        ];

        // Histórico fake
        $history = [
            (object)[
                "created_at" => "2025-09-01 10:20:00",
                "student_name" => "Ana Souza",
                "amount" => 50,
                "manager_name" => "Gestor 1"
            ],
            (object)[
                "created_at" => "2025-08-28 15:45:00",
                "student_name" => "Carlos Lima",
                "amount" => 30,
                "manager_name" => "Gestor 2"
            ],
            (object)[
                "created_at" => "2025-08-20 09:10:00",
                "student_name" => "Fernanda Oliveira",
                "amount" => 20,
                "manager_name" => "Gestor 1"
            ]
        ];

        // SEO e parâmetros para view
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Créditos IA",
            CONF_SITE_DESC,
            url("/company/ia-creditos"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["page"] = "ia-credits";
        $params["app"] = "ia-credits/index";
        $params["menu"] = "ia-credits"; // ativa menu lateral
        $params["message"] = flash();

        // Dados
        $params["balance"]  = $balance;
        $params["students"] = $students;
        $params["history"]  = $history;

        echo $this->view->render("credits", $params);
    }

    // Endpoint fake para conceder créditos
    public function grant(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (!$data || empty($data["students"]) || empty($data["amount"])) {
            echo json_encode(["success" => false, "message" => "Dados inválidos."]);
            return;
        }

        // Aqui futuramente vai salvar no banco
        echo json_encode([
            "success" => true,
            "message" => "Créditos concedidos.",
            "granted" => [
                "students" => $data["students"],
                "amount"   => (int)$data["amount"]
            ]
        ]);
    }
}
