<?php

namespace Source\Controllers\App;

use Source\Controllers\App\App;
use Source\Models\System\Tests\ModelTestAttempt;

/**
 * Tests Controller
 *
 * Gerencia apresentação de testes de absorção e coleta de respostas.
 * Integra com o design system Inshock.
 *
 * @package Source\Controllers\App
 */
class Tests extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Test - Show test questions
     *
     * Displays a test with multiple choice questions for a module.
     * Includes:
     * - Test identification and instructions
     * - 5 questions with 4 alternatives each
     * - Progress tracking
     * - Validation and confirmation modals
     * - Verification: if module has >1 test, all lessons must be completed first
     *
     * @param array $params Route parameters containing 'module_slug'
     * @return void
     * @throws \Exception When slug is missing or module not found
     */
    public function test(array $params): void
    {
        try {
            // Extract and validate slug parameter
            $slug = $params['module_slug'] ?? null;
            if (!$slug) {
                throw new \Exception("Slug do módulo não fornecido");
            }

            $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

            // Load module from database by slug
            $moduleModel = new \Source\Models\System\Module\ModelModule();
            $module = $moduleModel->find("slug = :slug", "slug={$slug}")->fetch();

            if (!$module) {
                throw new \Exception("Módulo '{$slug}' não encontrado no banco de dados");
            }

            // Load questions from database for this module
            $testModel = new \Source\Models\System\Tests\ModelTest();
            $testRecords = $testModel->buscarPorModulo($module->id);

            if (!$testRecords || count($testRecords) === 0) {
                throw new \Exception("Nenhuma questão encontrada para o módulo ID: {$module->id}");
            }

            $questionCount = count($testRecords);

            // If module has more than 1 test, verify all lessons are completed
            $allLessonsCompleted = true;
            if ($questionCount > 1) {
                // Load all lessons for this module
                $lessons = (new \Source\Models\System\Lesson\ModelLesson())
                    ->find("module_id = :mid", "mid={$module->id}")
                    ->fetch(true);

                // Load student's completed lessons for this module
                $completedLessons = (new \Source\Models\System\Lesson\ModelLessonCompletion())
                    ->find("student_id = :sid AND lesson_id IN (SELECT id FROM lessons WHERE module_id = :mid)",
                           "sid={$this->student->id}&mid={$module->id}")
                    ->fetch(true);

                $completedCount = !empty($completedLessons) ? count($completedLessons) : 0;
                $totalLessons = !empty($lessons) ? count($lessons) : 0;

                $allLessonsCompleted = ($completedCount === $totalLessons && $totalLessons > 0);

                // If not all lessons completed, redirect with error
                if (!$allLessonsCompleted) {
                    $this->logger->log("Test access blocked - lessons not completed", [
                        "slug" => $slug,
                        "module_id" => $module->id,
                        "completed_lessons" => $completedCount,
                        "total_lessons" => $totalLessons,
                        "user_id" => $this->student->id ?? null
                    ], "warning");

                    $this->message->error(
                        "Para fazer o teste, você precisa completar todas as aulas do módulo. " .
                        "Você completou $completedCount de $totalLessons aulas."
                    );
                    redirect("/app/modulos/{$slug}");
                    return;
                }
            }

            // Process questions to extract answer options
            $questions = [];
            foreach ($testRecords as $test) {
                $answers = json_decode($test->answers, true);
                if (!is_array($answers)) {
                    $answers = [];
                }

                $options = [];
                foreach ($answers as $answer) {
                    $options[] = (object) [
                        'value' => (string) $answer['id'],
                        'text' => $answer['text'] ?? ''
                    ];
                }

                $questions[] = (object) [
                    'id' => $test->id,
                    'text' => $test->question,
                    'options' => $options,
                    'weight' => $test->weight ?? 1
                ];
            }

            // Log access
            $this->logger->log("Test accessed", [
                "slug" => $slug,
                "module_id" => $module->id,
                "questions_count" => count($questions),
                "user_id" => $this->student->id ?? null
            ], "info");

            // Render test view
            echo $this->view->render("test", [
                "head" => "",
                "user" => $this->student,
                "guardian" => $this->guardian,
                "student" => $this->student,
                "module_slug" => $slug,
                "module_id" => $module->id,
                "module_title" => htmlspecialchars($module->title ?? "Teste"),
                "total_questions" => count($questions),
                "test_reward" => intval($module->reward ?? 0),
                "questions" => $questions
            ]);
        } catch (\Exception $e) {
            $this->logger->log("Test loading error", [
                "slug" => $slug ?? "unknown",
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null,
                "trace" => $e->getTraceAsString()
            ], "error");

            $this->message->error("Erro ao carregar o teste: " . $e->getMessage());
            redirect("/app/modulos");
        }
    }

    /**
     * Submit - Process test submission
     *
     * Receives and processes test answers, calculates score,
     * awards points, and returns results.
     *
     * @return void
     */
    public function submit(): void
    {
        try {
            // Get POST data
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data) {
                throw new \Exception("Dados inválidos");
            }

            $moduleSlug = $data['module_slug'] ?? null;
            $responses = $data['responses'] ?? [];
            $totalQuestions = $data['total_questions'] ?? 0;

            if (!$moduleSlug || empty($responses)) {
                throw new \Exception("Dados incompletos");
            }

            // Validate responses count
            if (count($responses) !== $totalQuestions) {
                throw new \Exception("Número de respostas inválido");
            }

            // Load module by slug
            $module = (new \Source\Models\System\Module\ModelModule())
                ->find("slug = :slug AND status = :status", "slug={$moduleSlug}&status=active")
                ->fetch();

            if (!$module) {
                throw new \Exception("Módulo não encontrado");
            }

            // Load all test questions for this module
            $testRecords = (new \Source\Models\System\Tests\ModelTest())
                ->buscarPorModulo($module->id);

            if (!$testRecords) {
                throw new \Exception("Nenhuma questão encontrada");
            }

            // Build answer key and calculate score
            $totalWeight = 0;
            $correctWeight = 0;

            foreach ($testRecords as $index => $test) {
                $answers = json_decode($test->answers, true);
                $weight = $test->weight ?? 1;
                $totalWeight += $weight;

                // Find correct answer ID
                $correctAnswerId = null;
                foreach ($answers as $answer) {
                    if ($answer['is_correct']) {
                        $correctAnswerId = $answer['id'];
                        break;
                    }
                }

                // Check if student answer is correct
                $studentAnswerId = $responses[$index] ?? null;
                if ($studentAnswerId && $studentAnswerId == $correctAnswerId) {
                    $correctWeight += $weight;
                }
            }

            // Calculate percentage
            $percentage = $totalWeight > 0 ? ($correctWeight / $totalWeight) * 100 : 0;
            $passed = $percentage >= 70;

            // Record test attempt
            $attempt = new ModelTestAttempt();
            $attempt->module_id = $module->id;
            $attempt->student_id = $this->student->id;
            $attempt->score = $correctWeight;
            $attempt->total_weight = $totalWeight;
            $attempt->percentage = round($percentage, 2);
            $attempt->passed = $passed ? 1 : 0;
            $attempt->answers = json_encode($responses, JSON_UNESCAPED_UNICODE);
            $attempt->finished_at = date('Y-m-d H:i:s');

            if (!$attempt->save()) {
                throw new \Exception("Erro ao salvar resultado do teste");
            }

            // Award points if passed (from module reward)
            $reward = 0;
            if ($passed) {
                $reward = $module->reward ?? 0;
                // TODO: Add points to student wallet if reward > 0
            }

            // Log submission
            $this->logger->log("Test submitted", [
                "slug" => $moduleSlug,
                "module_id" => $module->id,
                "user_id" => $this->student->id,
                "score" => $correctWeight,
                "total_weight" => $totalWeight,
                "percentage" => $percentage,
                "passed" => $passed,
                "reward" => $reward
            ], "info");

            // Return JSON response
            header('Content-Type: application/json');
            echo json_encode([
                "success" => true,
                "score" => round($percentage, 2),
                "passed" => $passed,
                "reward" => $reward,
                "redirect_url" => url("/app/modulos/{$moduleSlug}/review")
            ]);
        } catch (\Exception $e) {
            $this->logger->log("Test submission error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null,
                "trace" => $e->getTraceAsString()
            ], "error");

            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => "Erro ao processar teste. Tente novamente."
            ]);
        }
    }

    /**
     * Retake - Allow student to retake test
     *
     * Clears previous test result and allows student to retake.
     *
     * @param array $params Route parameters containing 'module_slug'
     * @return void
     */
    public function retake(array $params): void
    {
        try {
            $slug = $params['module_slug'] ?? null;
            if (!$slug) {
                throw new \Exception("Slug do módulo não fornecido");
            }

            // TODO: Clear previous test result from database
            // Then redirect to test page

            $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

            $this->logger->log("Test retaken", [
                "slug" => $slug,
                "user_id" => $this->student->id ?? null
            ], "info");

            // Redirect to test
            $this->message->success("Teste resetado. Você pode tentar novamente!");
            redirect("/app/prova/{$slug}");
        } catch (\Exception $e) {
            $this->logger->log("Test retake error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao resetar teste.");
            redirect("/app/modulos");
        }
    }

    /**
     * Get sample questions for testing
     *
     * Returns hardcoded sample questions (replace with DB queries)
     *
     * @return array
     */
    private function getSampleQuestions(): array
    {
        return [
            (object) [
                'id' => 1,
                'text' => 'Quais são os três caminhos principais que o vídeo apresenta para o uso do dinheiro?',
                'options' => [
                    (object) ['value' => 'a', 'text' => 'Gastar, economizar e investir.'],
                    (object) ['value' => 'b', 'text' => 'Comprar, vender e trocar.'],
                    (object) ['value' => 'c', 'text' => 'Guardar, doar e emprestar.'],
                    (object) ['value' => 'd', 'text' => 'Pagar, dividir e multiplicar.'],
                ],
                'correct_answer' => 'a'
            ],
            (object) [
                'id' => 2,
                'text' => 'Por que economizar é considerado importante segundo a aula?',
                'options' => [
                    (object) ['value' => 'a', 'text' => 'Porque ajuda a realizar sonhos maiores, como estudar ou comprar uma casa.'],
                    (object) ['value' => 'b', 'text' => 'Porque evita gastar dinheiro com coisas desnecessárias.'],
                    (object) ['value' => 'c', 'text' => 'Porque faz o dinheiro crescer sozinho.'],
                    (object) ['value' => 'd', 'text' => 'Porque é uma forma de ajudar outras pessoas.'],
                ],
                'correct_answer' => 'a'
            ],
            (object) [
                'id' => 3,
                'text' => 'O que acontece quando se investe o dinheiro no lugar certo?',
                'options' => [
                    (object) ['value' => 'a', 'text' => 'Ele se multiplica e cresce com o tempo.'],
                    (object) ['value' => 'b', 'text' => 'Ele desaparece rapidamente.'],
                    (object) ['value' => 'c', 'text' => 'Ele fica parado e perde valor.'],
                    (object) ['value' => 'd', 'text' => 'Ele é doado automaticamente.'],
                ],
                'correct_answer' => 'a'
            ],
            (object) [
                'id' => 4,
                'text' => 'Segundo o vídeo, o que pode acontecer se alguém gastar mais do que ganha?',
                'options' => [
                    (object) ['value' => 'a', 'text' => 'O dinheiro pode desaparecer rapidamente, como perder todas as vidas de um jogo.'],
                    (object) ['value' => 'b', 'text' => 'O dinheiro se multiplica sem controle.'],
                    (object) ['value' => 'c', 'text' => 'A pessoa se torna especialista em finanças.'],
                    (object) ['value' => 'd', 'text' => 'A pessoa aprende a economizar melhor.'],
                ],
                'correct_answer' => 'a'
            ],
            (object) [
                'id' => 5,
                'text' => 'Qual é a mensagem principal da aula sobre o dinheiro?',
                'options' => [
                    (object) ['value' => 'a', 'text' => 'Aprender a cuidar do dinheiro é como ter um superpoder que pode realizar sonhos e ajudar os outros.'],
                    (object) ['value' => 'b', 'text' => 'Gastar dinheiro é sempre a melhor escolha.'],
                    (object) ['value' => 'c', 'text' => 'O dinheiro só serve para comprar coisas.'],
                    (object) ['value' => 'd', 'text' => 'Investir é a única forma de ficar rico.'],
                ],
                'correct_answer' => 'a'
            ]
        ];
    }
}
