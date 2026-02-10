<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\User\ModelUser;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\License\ModelLicense;
use Source\Models\System\Support\ModelSupportTicket;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Engagement\ModelEngagement;

/**
 * Class Dashboard
 * Controla a tela inicial do Admin (cards + gráficos de resumo)
 */
class Dashboard extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Overview (cards + gráficos)
     *
     * @param array|null $data
     * @return void
     */
    public function overview(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Cards principais
        $usersCount    = (new ModelUser())->find()->count();
        $schoolsCount  = (new ModelSchool())->find()->count();
        $studentsCount = (new ModelStudent())->find("deleted_at IS NULL")->count();
        $licensesCount = (new ModelLicense())->find()->count();
        $ticketsOpen   = (new ModelSupportTicket())->find("status = :st", "st=open")->count();

        // Calcula dados REAIS de engajamento
        $engagementData = $this->getEngagementData();

        // SEO + params da view
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Dashboard",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;

        $params["cards"] = (object)[
            "users"    => $usersCount,
            "schools"  => $schoolsCount,
            "students" => $studentsCount,
            "licenses" => $licensesCount,
            "tickets"  => $ticketsOpen,
        ];

        $params["engagement"] = $engagementData;
        $params["page"]  = "dashboard";
        $params["app"]   = "dashboard/overview";
        $params["message"] = flash();

        echo $this->view->render("dashboard", $params);
    }

    /**
     * Retorna dados consolidados de engajamento
     * - Gráfico semanal (últimos 7 dias)
     * - Totais: hoje, semana, mês
     *
     * @return array
     */
    private function getEngagementData(): array
    {
        // Calcula engajamento semanal (últimos 7 dias) para o gráfico
        $weeklyData = $this->getWeeklyEngagementChart();

        // Calcula totais
        $today = $this->getTotalEngagement(date('Y-m-d'), date('Y-m-d'));
        $week = $this->getTotalEngagement(date('Y-m-d', strtotime('-6 days')), date('Y-m-d'));
        $month = $this->getTotalEngagement(date('Y-m-01'), date('Y-m-d'));

        return [
            'chart' => $weeklyData,
            'totals' => [
                'today' => $this->formatHours($today),
                'week' => $this->formatHours($week),
                'month' => $this->formatHours($month),
                'today_raw' => $today,
                'week_raw' => $week,
                'month_raw' => $month,
            ]
        ];
    }

    /**
     * Retorna dados para o gráfico de engajamento semanal
     * Formato: { labels: [...], data: [...] }
     *
     * @return array
     */
    private function getWeeklyEngagementChart(): array
    {
        $labels = [];
        $dataHours = [];

        // Últimos 7 dias (de 6 dias atrás até hoje)
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $dayName = $this->getDayName($date);

            // Busca engajamento do dia
            $engagements = (new ModelEngagement())
                ->find("date = :date", "date={$date}")
                ->fetch(true);

            $totalSeconds = 0;
            if (!empty($engagements)) {
                foreach ($engagements as $eng) {
                    $totalSeconds += (int)$eng->seconds;
                }
            }

            // Converte para horas
            $hours = round($totalSeconds / 3600, 1);

            $labels[] = $dayName;
            $dataHours[] = $hours;
        }

        return [
            'labels' => $labels,
            'data' => $dataHours
        ];
    }

    /**
     * Retorna o total de engajamento (em segundos) em um período
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return int Total em segundos
     */
    private function getTotalEngagement(string $startDate, string $endDate): int
    {
        $engagements = (new ModelEngagement())
            ->find("date >= :start AND date <= :end", "start={$startDate}&end={$endDate}")
            ->fetch(true);

        $totalSeconds = 0;
        if (!empty($engagements)) {
            foreach ($engagements as $eng) {
                $totalSeconds += (int)$eng->seconds;
            }
        }

        return $totalSeconds;
    }

    /**
     * Formata segundos em horas
     *
     * @param int $seconds
     * @return string (ex: "120h", "45.5h")
     */
    private function formatHours(int $seconds): string
    {
        $hours = round($seconds / 3600, 1);

        // Se for número inteiro, não mostra decimal
        if ($hours == floor($hours)) {
            return number_format($hours, 0, ',', '.') . 'h';
        }

        return number_format($hours, 1, ',', '.') . 'h';
    }

    /**
     * Retorna nome abreviado do dia da semana
     *
     * @param string $date (Y-m-d)
     * @return string (Seg, Ter, Qua, etc.)
     */
    private function getDayName(string $date): string
    {
        $dayOfWeek = date('w', strtotime($date));

        $days = [
            0 => 'Dom',
            1 => 'Seg',
            2 => 'Ter',
            3 => 'Qua',
            4 => 'Qui',
            5 => 'Sex',
            6 => 'Sáb'
        ];

        return $days[$dayOfWeek] ?? '';
    }
}
