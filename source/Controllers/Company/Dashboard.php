<?php
declare(strict_types=1);

namespace Source\Controllers\Company;

use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Models\System\Progress\ModelStudentProgressOverview;
use Source\Services\Progress\ModuleProgressService;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Tests\ModelTestAttempt;

/**
 * Controlador responsável pela Dashboard do Gestor da Escola
 */
class Dashboard extends Company
{
    /**
     * Serviço para gerenciar progresso de módulos
     * @var ModuleProgressService
     */
    private ModuleProgressService $moduleProgressService;

    public function __construct()
    {
        parent::__construct();
        $this->moduleProgressService = new ModuleProgressService();
    }

    /**
     * Tela principal da Dashboard
     */
    public function index(): void
    {
        // SEO + parâmetros
        $params = [];
        $params["head"] = $this->seo->render(
            "Visão Geral da Escola",
            CONF_SITE_DESC,
            url("/company"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        // Define qual menu deve estar ativo
        $params["menu"] = "dashboard";

        // Calcula dados REAIS para os cards de resumo
        $params["summary"] = [
            "totalAlunos"    => $this->getTotalStudents(),
            "turmasAtivas"   => $this->getActiveClassrooms(),
            "progressoMedio" => $this->getAverageProgress(),
            "creditosIa"     => 1340  // Mantido fixo - sistema de créditos IA pode ser implementado futuramente
        ];

        // Calcula engajamento semanal REAL baseado em atividades dos últimos 7 dias
        $params["engajamentoSemanal"] = $this->getWeeklyEngagement();

        // Calcula taxa de conclusão REAL de módulos por turma
        $params["taxaConclusao"] = $this->getClassroomCompletionRates();

        // Calcula estatísticas adicionais de alunos
        $params["studentStats"] = [
            "alunosAtivos"      => $this->getActiveStudents(),
            "alunosMaiaDe50"    => $this->getStudentsAboveProgress(50),
            "alunosMaiaDe80"    => $this->getStudentsAboveProgress(80),
            "testesRealizados"  => $this->getTotalTestAttempts(),
            "alunosInativos"    => $this->getInactiveStudents(),
            "taxaAtividade"     => $this->getActivityRate()
        ];

        // Mensagens flash
        $params["message"] = flash();

        // Renderiza view no tema admin
        echo $this->view->render("dashboard", $params);
    }

    /**
     * Retorna o total de alunos ativos da escola
     * @return int
     */
    private function getTotalStudents(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        return !empty($students) ? count($students) : 0;
    }

    /**
     * Retorna o total de turmas ativas da escola
     * @return int
     */
    private function getActiveClassrooms(): int
    {
        $classrooms = (new ModelClassroom())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        return !empty($classrooms) ? count($classrooms) : 0;
    }

    /**
     * Calcula o progresso médio de todos os alunos da escola
     * @return int Percentual arredondado (0-100)
     */
    private function getAverageProgress(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $totalProgress = 0.0;
        $studentCount = 0;

        foreach ($students as $student) {
            $progress = $this->calculateStudentProgress((int)$student->id);
            $totalProgress += $progress;
            $studentCount++;
        }

        return $studentCount > 0 ? (int)round($totalProgress / $studentCount) : 0;
    }

    /**
     * Calcula o progresso de um aluno específico
     * Reutiliza a mesma lógica do Dashboard do App
     *
     * @param int $studentId
     * @return float Percentual de progresso (0-100)
     */
    private function calculateStudentProgress(int $studentId): float
    {
        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=" . ModelModule::$STATUS_ACTIVE)
            ->order("ordination ASC")
            ->fetch(true);

        if (empty($modules)) {
            return 0.0;
        }

        $snapshotsByModule = [];
        $snapshotItems = (new ModelProgressSnapshot())->findByStudent($studentId);

        if (!empty($snapshotItems)) {
            foreach ($snapshotItems as $snapshotItem) {
                $snapshotsByModule[(int)$snapshotItem->module_id] = $snapshotItem;
            }
        }

        $totalProgressPercent = 0.0;
        $activeModulesCount = 0;

        foreach ($modules as $module) {
            $status = $this->moduleProgressService->getStatus($studentId, (int)$module->id);
            $moduleId = (int)$module->id;
            $snapshot = $snapshotsByModule[$moduleId] ?? null;
            $progressPercent = 0.0;

            if ($snapshot && $snapshot->progress_percent !== null) {
                $progressPercent = (float)$snapshot->progress_percent;
            }

            if ($status === 'completed') {
                $progressPercent = 100.0;
            }

            $progressPercent = max(0.0, min(100.0, $progressPercent));
            $totalProgressPercent += $progressPercent;
            $activeModulesCount++;
        }

        return $activeModulesCount > 0
            ? round($totalProgressPercent / $activeModulesCount, 2)
            : 0.0;
    }

    /**
     * Retorna dados de engajamento dos últimos 7 dias
     * Baseado em lesson_completions e test_attempts
     *
     * @return array
     */
    private function getWeeklyEngagement(): array
    {
        $labels = [];
        $data = [];

        // Busca alunos da escola
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            // Retorna 7 dias vazios se não houver alunos
            for ($i = 0; $i < 7; $i++) {
                $daysAgo = 6 - $i; // De 6 dias atrás até hoje
                $labels[] = $this->getDayLabel($daysAgo);
                $data[] = 0;
            }
            return ["labels" => $labels, "data" => $data];
        }

        $studentIds = array_map(fn($s) => (int)$s->id, $students);

        // Calcula engajamento dos últimos 7 dias (de 6 dias atrás até hoje)
        for ($i = 0; $i < 7; $i++) {
            $daysAgo = 6 - $i; // De 6 dias atrás até hoje
            $date = date('Y-m-d', strtotime("-{$daysAgo} days"));

            // Adiciona o label do dia correto
            $label = $this->getDayLabel($daysAgo);
            $labels[] = $label;

            $engagementCount = 0;

            // Conta lesson_completions do dia para TODOS os alunos
            $completions = (new ModelLessonCompletion())
                ->find(
                    "student_id IN (" . implode(',', $studentIds) . ") AND DATE(completed_at) = :date",
                    "date={$date}"
                )
                ->fetch(true);

            if (!empty($completions)) {
                $engagementCount += count($completions);
            }

            // Conta test_attempts do dia para TODOS os alunos
            $attempts = (new ModelTestAttempt())
                ->find(
                    "student_id IN (" . implode(',', $studentIds) . ") AND DATE(created_at) = :date",
                    "date={$date}"
                )
                ->fetch(true);

            if (!empty($attempts)) {
                $engagementCount += count($attempts);
            }

            $data[] = $engagementCount;
        }

        return ["labels" => $labels, "data" => $data];
    }

    /**
     * Retorna o label do dia da semana baseado no offset
     * @param int $daysAgo Quantos dias atrás (0 = hoje, 1 = ontem, etc)
     * @return string
     */
    private function getDayLabel(int $daysAgo): string
    {
        $dayOfWeek = (int)date('N', strtotime("-{$daysAgo} days")); // 1 = Segunda, 7 = Domingo

        $dayLabels = [
            1 => 'Seg',
            2 => 'Ter',
            3 => 'Qua',
            4 => 'Qui',
            5 => 'Sex',
            6 => 'Sáb',
            7 => 'Dom'
        ];

        return $dayLabels[$dayOfWeek];
    }

    /**
     * Calcula a taxa de conclusão de módulos por turma
     * @return array
     */
    private function getClassroomCompletionRates(): array
    {
        $classrooms = (new ModelClassroom())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->order("name ASC")
            ->fetch(true);

        if (empty($classrooms)) {
            return [];
        }

        $rates = [];

        foreach ($classrooms as $classroom) {
            $students = (new ModelStudent())
                ->find(
                    "classroom_id = :cid AND deleted_at IS NULL",
                    "cid={$classroom->id}"
                )
                ->fetch(true);

            if (empty($students)) {
                continue;
            }

            // Calcula progresso médio da turma
            $totalProgress = 0.0;
            $studentCount = 0;

            foreach ($students as $student) {
                $progress = $this->calculateStudentProgress((int)$student->id);
                $totalProgress += $progress;
                $studentCount++;
            }

            $averageProgress = $studentCount > 0
                ? (int)round($totalProgress / $studentCount)
                : 0;

            $rates[] = [
                "turma" => $classroom->name,
                "conclusao" => $averageProgress
            ];
        }

        return $rates;
    }

    /**
     * Retorna o total de alunos com atividade nos últimos 7 dias
     * @return int
     */
    private function getActiveStudents(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $studentIds = array_map(fn($s) => (int)$s->id, $students);
        $dateOneWeekAgo = date('Y-m-d', strtotime('-7 days'));

        // Busca alunos que completaram lições nos últimos 7 dias
        $activeInLessons = (new ModelLessonCompletion())
            ->find(
                "student_id IN (" . implode(',', $studentIds) . ") AND completed_at >= :date",
                "date={$dateOneWeekAgo}"
            )
            ->fetch(true);

        // Busca alunos que fizeram testes nos últimos 7 dias
        $activeInTests = (new ModelTestAttempt())
            ->find(
                "student_id IN (" . implode(',', $studentIds) . ") AND created_at >= :date",
                "date={$dateOneWeekAgo}"
            )
            ->fetch(true);

        // Monta lista de IDs únicos de alunos ativos
        $activeStudentIds = [];
        if (!empty($activeInLessons)) {
            foreach ($activeInLessons as $item) {
                $activeStudentIds[(int)$item->student_id] = true;
            }
        }
        if (!empty($activeInTests)) {
            foreach ($activeInTests as $item) {
                $activeStudentIds[(int)$item->student_id] = true;
            }
        }

        return count($activeStudentIds);
    }

    /**
     * Retorna quantidade de alunos com progresso acima de um percentual específico
     * @param int $minProgress Percentual mínimo (0-100)
     * @return int
     */
    private function getStudentsAboveProgress(int $minProgress): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $countAbove = 0;

        foreach ($students as $student) {
            $progress = $this->calculateStudentProgress((int)$student->id);
            if ($progress >= $minProgress) {
                $countAbove++;
            }
        }

        return $countAbove;
    }

    /**
     * Retorna o total de testes realizados pelos alunos da escola
     * @return int
     */
    private function getTotalTestAttempts(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $studentIds = array_map(fn($s) => (int)$s->id, $students);

        $attempts = (new ModelTestAttempt())
            ->find("student_id IN (" . implode(',', $studentIds) . ")")
            ->fetch(true);

        return !empty($attempts) ? count($attempts) : 0;
    }

    /**
     * Retorna alunos sem nenhuma atividade nos últimos 7 dias
     * @return int
     */
    private function getInactiveStudents(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $studentIds = array_map(fn($s) => (int)$s->id, $students);
        $dateOneWeekAgo = date('Y-m-d', strtotime('-7 days'));

        // Busca alunos com atividade
        $activeIds = [];

        $activeInLessons = (new ModelLessonCompletion())
            ->find(
                "student_id IN (" . implode(',', $studentIds) . ") AND completed_at >= :date",
                "date={$dateOneWeekAgo}"
            )
            ->fetch(true);

        if (!empty($activeInLessons)) {
            foreach ($activeInLessons as $item) {
                $activeIds[(int)$item->student_id] = true;
            }
        }

        $activeInTests = (new ModelTestAttempt())
            ->find(
                "student_id IN (" . implode(',', $studentIds) . ") AND created_at >= :date",
                "date={$dateOneWeekAgo}"
            )
            ->fetch(true);

        if (!empty($activeInTests)) {
            foreach ($activeInTests as $item) {
                $activeIds[(int)$item->student_id] = true;
            }
        }

        // Alunos inativos = total - ativos
        return count($students) - count($activeIds);
    }

    /**
     * Calcula a taxa de atividade percentual (alunos ativos / total)
     * @return int
     */
    private function getActivityRate(): int
    {
        $students = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->fetch(true);

        if (empty($students)) {
            return 0;
        }

        $total = count($students);
        $active = $this->getActiveStudents();

        return $total > 0 ? (int)round(($active / $total) * 100) : 0;
    }
}
