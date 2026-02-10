<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\Ranking\ModelRankingSnapshot;

class Reports extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Relatórios Globais
     */
    public function list(?array $data): void
    {
        
        $ranking = (new ModelRankingSnapshot())
            ->find()
            ->order("created_at DESC")
            ->limit(10)
            ->fetch(true);

        $ranking_data = [];
        if (!empty($ranking)) {
            foreach ($ranking as $row) {
                // Buscar nome da escola
                $school = (new ModelSchool())->findById($row->school_id);

                $ranking_data[] = (object)[
                    "nome"        => $school ? $school->name : "—",
                    "points"      => $row->info->points ?? 0,
                    "municipality"=> $row->info->municipality ?? "—",
                    "created_at"  => $row->created_at,
                ];
            }
        }

        // Mock de engajamento (labels + dados)
        $engagement_labels = ["Jan", "Fev", "Mar", "Abr", "Mai"];
        $engagement_data   = [120, 200, 150, 300, 250];

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Relatórios",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["page"] = "reports";
        $params["app"] = "reports/list";
        $params["message"] = flash();

        // Dados usados pela view
        $params["ranking"]            = $ranking_data;
        $params["engagement_labels"]  = $engagement_labels;
        $params["engagement_data"]    = $engagement_data;

        echo $this->view->render("reports", $params);
    }

    /**
     * Exportação de relatórios (BNCC / ENEF)
     */
    public function export(array $data): void
    {
        $type = $data["type"] ?? null;

        if ($type === "bncc") {
            header("Content-Type: text/csv");
            header("Content-Disposition: attachment; filename=relatorio_bncc.csv");
            echo "Escola;Município;Pontuação\n";
            echo "Escola Alpha;Cidade X;250\n";
            echo "Escola Beta;Cidade Y;300\n";
        } elseif ($type === "enef") {
            header("Content-Type: text/csv");
            header("Content-Disposition: attachment; filename=relatorio_enef.csv");
            echo "Escola;Município;Pontuação\n";
            echo "Escola Gama;Cidade Z;180\n";
            echo "Escola Delta;Cidade W;400\n";
        } else {
            echo "Tipo de exportação inválido.";
        }
    }
}
