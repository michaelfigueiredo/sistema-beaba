<?php

namespace Source\Controllers\Company;

class Reports extends Company
{
    // Construtor
    public function __construct()
    {
        parent::__construct();
    }

    // Index - Tela principal dos relatórios
    public function index(): void
    {
        // Relatórios por turma (fake)
        $classroomReports = [
            (object)[
                "classroom" => "5º A",
                "total_students" => 28,
                "progress_avg" => 72,
                "exams_passed" => 15
            ],
            (object)[
                "classroom" => "5º B",
                "total_students" => 26,
                "progress_avg" => 68,
                "exams_passed" => 12
            ],
            (object)[
                "classroom" => "6º A",
                "total_students" => 30,
                "progress_avg" => 81,
                "exams_passed" => 20
            ]
        ];

        // 🔹 Engajamento fake (garantindo que labels e data sempre existam)
        $engagement = [
            "labels" => ["Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"],
            "data"   => [120, 135, 98, 145, 160, 80, 110] // horas totais por dia
        ];

        // Exportações BNCC/ENEF (fake)
        $bnccExports = [
            (object)[
                "id" => 1,
                "file" => "relatorio_bncc_agosto.pdf",
                "created_at" => "2025-08-31 18:00:00",
                "type" => "BNCC"
            ],
            (object)[
                "id" => 2,
                "file" => "relatorio_enef_julho.pdf",
                "created_at" => "2025-07-31 17:30:00",
                "type" => "ENEF"
            ]
        ];

        // SEO e parâmetros
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Relatórios",
            CONF_SITE_DESC,
            url("/company/relatorios"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        $params["page"] = "reports";
        $params["app"] = "reports/index";
        $params["menu"] = "reports";
        $params["message"] = flash();

        // 🔹 Passando os dados para a view
        $params["classroomReports"] = $classroomReports;
        $params["engagement"]       = $engagement;
        $params["bnccExports"]      = $bnccExports;

        echo $this->view->render("reports", $params);
    }


    // Relatório de engajamento filtrado por período (fake)
    public function engagement(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $period = $data["period"] ?? "semana";

        // Fake: gera dados conforme período
        $response = [];
        if ($period === "semana") {
            $response = [
                "labels" => ["Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"],
                "data"   => [120, 140, 100, 150, 160, 90, 130]
            ];
        } elseif ($period === "mes") {
            $response = [
                "labels" => ["Semana 1", "Semana 2", "Semana 3", "Semana 4"],
                "data"   => [450, 520, 480, 600]
            ];
        }

        echo json_encode(["success" => true, "chart" => $response]);
    }

    // Exportações BNCC/ENEF (fake)
    public function bncc(): void
    {
        $data = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $type = $data["type"] ?? "BNCC";

        // Aqui futuramente geramos o PDF de exportação
        echo json_encode([
            "success" => true,
            "message" => "Exportação {$type} gerada com sucesso!",
            "file" => "relatorio_" . strtolower($type) . "_" . date("Y-m-d") . ".pdf"
        ]);
    }
}
