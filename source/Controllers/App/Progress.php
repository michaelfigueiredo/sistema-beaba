<?php

namespace Source\Controllers\App;

use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Tests\ModelTest;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Transaction\ModelTransaction;
use Source\Models\System\Wallet\ModelWallet;
use Source\Services\Progress\ModuleProgressService;

/**
 * Class Progress
 * Página de progresso geral do aluno com histórico e gráficos
 */
class Progress extends App
{
    /**
     * Exibir página de progresso geral
     *
     * @param array|null $data
     * @return void
     */
    public function index(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $studentId = $this->student->id;

        // ============================================
        // 1. CALCULAR PROGRESSO GERAL
        // ============================================

        $completedLessonsCount = count((new ModelLessonCompletion())
            ->find("student_id = :id", "id={$studentId}")
            ->fetch(true) ?? []);

        $totalLessonsCount = count((new ModelLesson())
            ->find("deleted_at IS NULL")
            ->fetch(true) ?? []);

        $passedTestsCount = count((new ModelTestAttempt())
            ->find("student_id = :id AND passed = :passed", "id={$studentId}&passed=1")
            ->fetch(true) ?? []);

        $totalTestsCount = count((new ModelTest())
            ->find("deleted_at IS NULL")
            ->fetch(true) ?? []);

        $totalContent = $totalLessonsCount + $totalTestsCount;
        $completedContent = $completedLessonsCount + $passedTestsCount;
        $progressPercentage = $totalContent > 0 ? round(($completedContent / $totalContent) * 100) : 0;

        // ============================================
        // 2. MÓDULOS COMPLETADOS
        // ============================================

        $modules = (new ModelModule())
            ->find("deleted_at IS NULL")
            ->order("ordination ASC")
            ->fetch(true) ?? [];

        $progressService = new ModuleProgressService();
        $completedModulesCount = 0;
        $moduleProgress = [];

        foreach ($modules as $module) {
            $isCompleted = $progressService->isModuleCompleted($studentId, $module->id);
            if ($isCompleted) {
                $completedModulesCount++;
            }

            $status = $progressService->getStatus($studentId, $module->id);

            // Calcular progresso real do módulo em tempo real
            // 1. Contar total de aulas no módulo
            $totalLessonsInModule = count((new ModelLesson())
                ->find("module_id = :mid AND deleted_at IS NULL", "mid={$module->id}")
                ->fetch(true) ?? []);

            // 2. Contar aulas completadas neste módulo específico
            $allLessonIds = (new ModelLesson())
                ->find("module_id = :mid", "mid={$module->id}")
                ->fetch(true) ?? [];

            $completedLessonsInModule = 0;
            $lastActivityDate = null;

            if (!empty($allLessonIds)) {
                foreach ($allLessonIds as $lesson) {
                    $isCompleted = (new ModelLessonCompletion())
                        ->find("student_id = :sid AND lesson_id = :lid",
                               "sid={$studentId}&lid={$lesson->id}")
                        ->fetch();

                    if ($isCompleted) {
                        $completedLessonsInModule++;
                        // Capturar data mais recente
                        if (!$lastActivityDate || strtotime($isCompleted->completed_at) > strtotime($lastActivityDate)) {
                            $lastActivityDate = $isCompleted->completed_at;
                        }
                    }
                }
            }

            // 3. Calcular progresso em percentual
            $progressPercent = 0;
            if ($totalLessonsInModule > 0) {
                $progressPercent = round(($completedLessonsInModule / $totalLessonsInModule) * 100);
            }

            $moduleProgress[] = [
                'module' => $module,
                'status' => $status,
                'lessons_done' => $completedLessonsInModule,
                'total_lessons' => $totalLessonsInModule,
                'progress_percent' => $progressPercent,
                'last_event_at' => $lastActivityDate
            ];
        }

        // ============================================
        // 3. ESTATÍSTICAS
        // ============================================

        // Média de pontuação em testes
        $allAttempts = (new ModelTestAttempt())
            ->find("student_id = :id AND finished_at IS NOT NULL", "id={$studentId}")
            ->fetch(true) ?? [];

        $averageTestScore = 0;
        if (!empty($allAttempts)) {
            $totalPercentage = array_sum(array_map(fn($a) => $a->percentage, $allAttempts));
            $averageTestScore = round($totalPercentage / count($allAttempts), 1);
        }

        // Saldo D$
        $wallet = (new ModelWallet())->find("student_id = :id", "id={$studentId}")->fetch();
        $walletBalance = $wallet ? $wallet->balance_ds : 0;

        // Total ganho
        $totalEarned = 0;
        if ($wallet) {
            $earnedTransactions = (new ModelTransaction())
                ->find("wallet_id = :wid AND type = :type",
                       "wid={$wallet->id}&type=earned")
                ->fetch(true) ?? [];

            if (!empty($earnedTransactions)) {
                $totalEarned = array_sum(array_map(fn($t) => $t->amount_ds, $earnedTransactions));
            }
        }

        // ============================================
        // 4. DADOS PARA GRÁFICO (últimos 30 dias)
        // ============================================

        $chartData = $this->buildChartData($studentId);

        // ============================================
        // 5. TIMELINE DE ATIVIDADES
        // ============================================

        $timeline = $this->buildTimeline($studentId);

        // ============================================
        // 6. RENDERIZAR VIEW
        // ============================================

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Progresso Geral",
            "Acompanhe seu progresso completo na plataforma Beabá Do Dindin",
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = isset($_COOKIE[$this->lgpd_key]);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["student"] = $this->student;
        $params["message"] = flash();

        // Dados de progresso geral
        $params["progressPercentage"] = $progressPercentage;
        $params["completedModulesCount"] = $completedModulesCount;
        $params["totalModulesCount"] = count($modules);
        $params["completedLessonsCount"] = $completedLessonsCount;
        $params["totalLessonsCount"] = $totalLessonsCount;
        $params["passedTestsCount"] = $passedTestsCount;
        $params["totalTestsCount"] = $totalTestsCount;
        $params["completedContentCount"] = $completedContent;
        $params["totalContentCount"] = $totalContent;

        // Estatísticas
        $params["averageTestScore"] = $averageTestScore;
        $params["walletBalance"] = $walletBalance;
        $params["totalEarned"] = $totalEarned;

        // Dados do gráfico
        $params["chartData"] = $chartData;

        // Progresso por módulo
        $params["moduleProgress"] = $moduleProgress;

        // Timeline
        $params["timeline"] = $timeline;

        echo $this->view->render("progress", $params);
    }

    /**
     * Construir dados para o gráfico (últimos 30 dias)
     *
     * @param int $studentId
     * @return array
     */
    private function buildChartData(int $studentId): array
    {
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));

        // Buscar aulas completadas nos últimos 30 dias
        $lessons = (new ModelLessonCompletion())
            ->find("student_id = :id AND completed_at >= :date",
                   "id={$studentId}&date={$thirtyDaysAgo}")
            ->order("completed_at ASC")
            ->fetch(true) ?? [];

        // Buscar testes aprovados nos últimos 30 dias
        $tests = (new ModelTestAttempt())
            ->find("student_id = :id AND passed = :passed AND finished_at >= :date",
                   "id={$studentId}&passed=1&date={$thirtyDaysAgo}")
            ->order("finished_at ASC")
            ->fetch(true) ?? [];

        // Inicializar array de datas
        $chartData = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartData[$date] = ['lessons' => 0, 'tests' => 0];
        }

        // Contar aulas por data
        foreach ($lessons as $lesson) {
            $date = date('Y-m-d', strtotime($lesson->completed_at));
            if (isset($chartData[$date])) {
                $chartData[$date]['lessons']++;
            }
        }

        // Contar testes por data
        foreach ($tests as $test) {
            $date = date('Y-m-d', strtotime($test->finished_at));
            if (isset($chartData[$date])) {
                $chartData[$date]['tests']++;
            }
        }

        // Acumular valores
        $lessonCount = 0;
        $testCount = 0;
        $finalData = [
            'labels' => [],
            'lessons' => [],
            'tests' => []
        ];

        foreach ($chartData as $date => $counts) {
            $lessonCount += $counts['lessons'];
            $testCount += $counts['tests'];

            $finalData['labels'][] = date('d/m', strtotime($date));
            $finalData['lessons'][] = $lessonCount;
            $finalData['tests'][] = $testCount;
        }

        return $finalData;
    }

    /**
     * Construir timeline de atividades recentes
     *
     * @param int $studentId
     * @return array
     */
    private function buildTimeline(int $studentId): array
    {
        // Buscar últimas 10 aulas
        $recentLessons = (new ModelLessonCompletion())
            ->find("student_id = :id", "id={$studentId}")
            ->order("completed_at DESC")
            ->limit(10)
            ->fetch(true) ?? [];

        // Buscar últimos 10 testes
        $recentTests = (new ModelTestAttempt())
            ->find("student_id = :id AND finished_at IS NOT NULL", "id={$studentId}")
            ->order("finished_at DESC")
            ->limit(10)
            ->fetch(true) ?? [];

        // Mesclar aulas com testes
        $timeline = [];

        foreach ($recentLessons as $lesson) {
            // Buscar informações da aula e módulo
            $lessonData = (new ModelLesson())
                ->find("id = :id", "id={$lesson->lesson_id}")
                ->fetch();

            if ($lessonData) {
                $moduleData = (new ModelModule())
                    ->find("id = :id", "id={$lessonData->module_id}")
                    ->fetch();

                $timeline[] = [
                    'type' => 'lesson',
                    'icon' => 'fa-book',
                    'title' => 'Aula concluída',
                    'description' => htmlspecialchars($lessonData->title),
                    'module' => htmlspecialchars($moduleData ? $moduleData->title : 'Módulo desconhecido'),
                    'date' => $lesson->completed_at,
                    'timestamp' => strtotime($lesson->completed_at)
                ];
            }
        }

        foreach ($recentTests as $test) {
            $moduleData = (new ModelModule())
                ->find("id = :id", "id={$test->module_id}")
                ->fetch();

            $status = $test->passed ? 'APROVADO' : 'REPROVADO';
            $statusClass = $test->passed ? 'success' : 'warning';

            $timeline[] = [
                'type' => 'test',
                'icon' => 'fa-check-circle',
                'title' => "Teste {$status}",
                'description' => htmlspecialchars($moduleData ? $moduleData->title : 'Módulo desconhecido'),
                'module' => htmlspecialchars($moduleData ? $moduleData->title : 'Módulo desconhecido'),
                'score' => round($test->percentage, 1),
                'date' => $test->finished_at,
                'timestamp' => strtotime($test->finished_at),
                'statusClass' => $statusClass
            ];
        }

        // Ordenar por data DESC
        usort($timeline, fn($a, $b) => $b['timestamp'] - $a['timestamp']);

        // Limitar a 10 itens
        $timeline = array_slice($timeline, 0, 10);

        return $timeline;
    }
}
