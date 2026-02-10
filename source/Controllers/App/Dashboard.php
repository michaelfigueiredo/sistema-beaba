<?php

namespace Source\Controllers\App;

use Source\Models\System\Module\ModelModule;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Tests\ModelTest;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\News\ModelNews;
use Source\Services\Progress\ModuleProgressService;

/**
 * Dashboard Controller
 */
class Dashboard extends App
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Exibe o dashboard principal
     */
    public function dashboard()
    {

        try {

            // DADOS DO DASHBOARD (App já validou autenticação e autorização)
            $wallet = (new ModelWallet())->findByStudent($this->student->id);
            $balance = $wallet ? $wallet->balance_ds : 0;

            $allModules = (new ModelModule())
                ->find()
                ->order("ordination ASC")
                ->fetch(true);

            $completedLessons = (new ModelLessonCompletion())
                ->find("student_id = :id", "id={$this->student->id}")
                ->fetch(true);

            // Calcular progresso corretamente (aulas + provas)
            $totalProgress = $this->calculateStudentProgress($this->student->id);

            // Mapear status dos módulos usando a lógica centralizada
            $modules = $this->mapModulesWithStatus($allModules);

            // Enriquecer módulos com aulas
            $modules = $this->enrichModulesWithLessons($modules, $this->student->id);

            // Contar módulos para informação adicional
            $completedCount = !empty($completedLessons) ? count($completedLessons) : 0;
            $totalModules = !empty($allModules) ? count($allModules) : 0;

            // Buscar notícias ativas para alunos
            $now = date("Y-m-d H:i:s");
            $news = [];
            if (!empty($this->student) && !empty($this->student->school_id)) {
                $news = (new ModelNews())
                    ->find(
                        "(audience = :audience OR audience = :all)
                         AND (starts_at IS NULL OR starts_at <= :now)
                         AND (ends_at IS NULL OR ends_at >= :now)
                         AND school_id = :school_id",
                        "audience=aluno&all=all&now={$now}&school_id={$this->student->school_id}"
                    )
                    ->order("created_at DESC")
                    ->limit(10)
                    ->fetch(true);
            }

            // RENDERIZAR
            echo $this->view->render("dashboard", [
                "head" => "",
                "user" => $this->user,
                "guardian" => $this->guardian,
                "student" => $this->student,
                "balance" => $balance,
                "total_progress" => $totalProgress,
                "completed_modules" => $completedCount,
                "total_modules" => $totalModules,
                "modules" => $modules,
                "news" => $news
            ]);
            

        } catch (\Exception $e) {
            // Log do erro
            error_log("[Dashboard] Erro: " . $e->getMessage());
            error_log("[Dashboard] Stack: " . $e->getTraceAsString());

            // Exibir erro se debug ativo
            if (defined('CONF_DEBUG') && CONF_DEBUG) {
                echo "<pre style='color: red; font-family: monospace; padding: 20px;'>";
                echo "ERRO NO DASHBOARD:\n\n";
                echo $e->getMessage() . "\n";
                echo "Arquivo: " . $e->getFile() . " (linha " . $e->getLine() . ")\n\n";
                echo $e->getTraceAsString();
                echo "</pre>";
                exit();
            }

            $this->message->error("Erro ao carregar dashboard.")->flash();
            redirect("/app/sair");
            exit();
        }
    }

    /**
     * Calcula o progresso do aluno baseado em aulas + provas
     *
     * Fórmula: (aulas_completadas + provas_aprovadas) / (total_aulas + total_provas) * 100
     *
     * @param int $studentId ID do aluno
     * @return int Percentual de progresso (0-100)
     */
    private function calculateStudentProgress(int $studentId): int
    {
        try {
            // Contar aulas completadas pelo aluno
            $completedLessons = (new ModelLessonCompletion())
                ->find("student_id = :id", "id={$studentId}")
                ->fetch(true);

            $completedLessonsCount = !empty($completedLessons) ? count($completedLessons) : 0;

            // Contar total de aulas (não deletadas)
            $allLessons = (new ModelLesson())
                ->find("deleted_at IS NULL")
                ->fetch(true);

            $totalLessonsCount = !empty($allLessons) ? count($allLessons) : 0;

            // Contar testes aprovados pelo aluno
            $passedTests = (new ModelTestAttempt())
                ->find("student_id = :id AND passed = :passed", "id={$studentId}&passed=1")
                ->fetch(true);

            $passedTestsCount = !empty($passedTests) ? count($passedTests) : 0;

            // Contar total de testes (questões únicas por módulo)
            // Cada módulo tem seus testes, então contamos testes distintos
            $allTests = (new ModelTest())
                ->find("deleted_at IS NULL")
                ->fetch(true);

            $totalTestsCount = !empty($allTests) ? count($allTests) : 0;

            // Calcular total de conteúdo (aulas + testes)
            $totalContent = $totalLessonsCount + $totalTestsCount;

            // Se não há conteúdo, retorna 0
            if ($totalContent === 0) {
                return 0;
            }

            // Calcular progresso: (aulas_concluídas + testes_aprovados) / total_conteúdo * 100
            $completedContent = $completedLessonsCount + $passedTestsCount;
            $progressPercentage = round(($completedContent / $totalContent) * 100);

            // Garantir que não ultrapasse 100%
            return min($progressPercentage, 100);

        } catch (\Exception $e) {
            // Log do erro
            error_log("[Dashboard] Erro ao calcular progresso: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Enriquece os módulos com lista de aulas
     *
     * Adiciona as aulas de cada módulo ao objeto do módulo para exibição no dashboard
     *
     * @param array $modules
     * @param int $studentId
     * @return array
     */
    private function enrichModulesWithLessons(array $modules, int $studentId): array
    {
        foreach ($modules as $module) {
            // Buscar aulas do módulo
            $lessons = (new ModelLesson())
                ->find("module_id = :m", "m={$module->id}")
                ->order("ord ASC, id ASC")
                ->fetch(true);

            if (!empty($lessons)) {
                // Buscar aulas completadas do aluno
                $completedLessons = (new ModelLessonCompletion())
                    ->find("student_id = :id", "id={$studentId}")
                    ->fetch(true);

                $completedLessonIds = [];
                if (!empty($completedLessons)) {
                    foreach ($completedLessons as $completion) {
                        $completedLessonIds[] = $completion->lesson_id;
                    }
                }

                // Mapear aulas com status de conclusão
                $mappedLessons = [];

                foreach ($lessons as $lesson) {
                    $isCompleted = in_array($lesson->id, $completedLessonIds);

                    $mappedLessons[] = (object) [
                        'id' => $lesson->id,
                        'title' => $lesson->title ?? 'Aula',
                        'is_completed' => $isCompleted,
                        'reward' => $lesson->reward ?? 0
                    ];
                }

                $module->lessons = $mappedLessons;
            } else {
                $module->lessons = [];
                $module->first_incomplete_lesson_slug = null;
            }
        }

        return $modules;
    }

    /**
     * Mapeia status dos módulos usando ModuleProgressService
     *
     * Usa a lógica centralizada de progresso para determinar o status correto de cada módulo:
     * - locked: módulo anterior não foi completado
     * - available: módulo anterior foi completado
     * - ready_for_exam: todas as aulas foram concluídas
     * - completed: aulas concluídas E teste aprovado (≥70%)
     */
    private function mapModulesWithStatus(?array $allModules = []): array
    {
        if (empty($allModules)) {
            return [];
        }

        $moduleProgressService = new ModuleProgressService();
        $modules = [];

        foreach ($allModules as $index => $module) {
            // Usar o serviço para obter o status correto do módulo
            $status = $moduleProgressService->getStatus($this->student->id, (int)$module->id);

            $modules[] = (object) [
                "id" => $module->id ?? null,
                "title" => $module->title ?? "Módulo",
                "slug" => $module->slug ?? str_slug($module->title ?? "modulo-{$index}"),
                "order" => $module->ordination ?? ($index + 1),
                "reward" => $module->reward ?? 0,
                "status" => $status
            ];
        }

        return $modules;
    }
}
