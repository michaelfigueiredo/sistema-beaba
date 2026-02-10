<?php

namespace Source\Controllers\App;

use Source\Controllers\App\App;

/**
 * Modules Controller
 *
 * Gerencia apresentação de módulos de aprendizado com aulas e progresso.
 * Integra com o design system Inshock (Tailwind + Custom components)
 *
 * @package Source\Controllers\App
 */
class Modules extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * List Lessons - Show module details with lessons grid
     *
     * Displays a module overview with:
     * - Module metadata (title, description, stats)
     * - Progress tracker
     * - Lessons grid with status (completed, available, locked)
     * - Reward information
     *
     * @param array $params Route parameters containing 'slug'
     * @return void
     * @throws \Exception When slug is missing or module not found
     */
    public function listLessons(array $params): void
    {
        try {
            // Extract and validate slug parameter
            $slug = $params['slug'] ?? null;
            if (!$slug) {
                throw new \Exception("Slug do módulo não fornecido");
            }

            $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

            // Load module data from database by slug
            $module = (new \Source\Models\System\Module\ModelModule())
                ->find("slug = :slug", "slug={$slug}")
                ->fetch();

            if (!$module) {
                throw new \Exception("Módulo não encontrado: {$slug}");
            }

            // Load all lessons for this specific module ordered by ordination
            $lessons = (new \Source\Models\System\Lesson\ModelLesson())
                ->findByModule($module->id);

            // Load student's completed lessons (all completed lessons)
            $completedLessons = (new \Source\Models\System\Lesson\ModelLessonCompletion())
                ->find("student_id = :id", "id={$this->student->id}")
                ->fetch(true);

            // Extract completed lesson IDs
            $completedLessonIds = [];
            if (!empty($completedLessons)) {
                foreach ($completedLessons as $completion) {
                    $completedLessonIds[] = $completion->lesson_id;
                }
            }

            // Map lessons with status (completed/available/locked)
            $mappedLessons = $this->mapLessonsWithStatus($lessons, $completedLessonIds);

            // Calculate completed lessons count for this module
            $completedLessonsCount = count(array_filter($mappedLessons, function($lesson) {
                return $lesson->status === "completed";
            }));

            // Load questions to determine if test is locked
            $testQuestions = (new \Source\Models\System\Tests\ModelTest())
                ->buscarPorModulo($module->id);
            $questionCount = !empty($testQuestions) ? count($testQuestions) : 0;

            // Determine if test is locked (more than 1 question and not all lessons completed)
            $testLocked = false;
            if ($questionCount > 1) {
                $totalLessons = count($mappedLessons);
                $testLocked = ($completedLessonsCount !== $totalLessons);
            }

            // Check if student has already completed the test for this module
            $testAttempt = (new \Source\Models\System\Tests\ModelTestAttempt())
                ->find("student_id = :sid AND module_id = :mid AND passed = 1",
                       "sid={$this->student->id}&mid={$module->id}")
                ->fetch();
            $testCompleted = !empty($testAttempt);

            // Log access
            $this->logger->log("Module accessed", [
                "slug" => $slug,
                "module_id" => $module->id,
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
                "total_lessons" => count($mappedLessons),
                "completed_lessons" => $completedLessonsCount,
                "test_locked" => $testLocked,
                "question_count" => $questionCount
            ], "info");

            // Render module view with dynamic data
            echo $this->view->render("modules-list", [
                "head" => "",
                "user" => $this->student,
                "guardian" => $this->guardian,
                "student" => $this->student,
                "module_slug" => $slug,
                // Module metadata from database
                "module_title" => $module->title ?? "Módulo",
                "module_order" => $module->ordination ?? 1,
                "module_total" => count($mappedLessons),
                "module_description" => $module->bncc_objectives ?? "Descrição do módulo não disponível",
                "module_difficulty" => $module->difficulty ?? "Não especificada",
                "module_estimated_time" => $module->estimated_time ?? "Não especificado",
                "module_total_reward" => $module->reward ?? 0,
                // Progress tracking
                "completed_lessons" => $completedLessonsCount,
                // Test status
                "test_locked" => $testLocked,
                "test_completed" => $testCompleted,
                "test_question_count" => $questionCount,
                // Lessons data from database
                "lessons" => $mappedLessons
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Module loading error", [
                "slug" => $slug ?? "unknown",
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar o módulo. Tente novamente.");
            redirect("/app");
        }
    }

/**
     * Map lessons with student status
     *
     * Determines the status of each lesson based on student progress:
     * - completed: Student has completed this lesson
     * - available: Lesson is unlocked (all previous lessons completed)
     * - locked: Lesson is locked (previous lessons not completed)
     *
     * @param array|null $lessons All lessons for the module
     * @param array $completedLessonIds IDs of lessons completed by student
     * @return array Lessons with status information
     */
    private function mapLessonsWithStatus(?array $lessons = [], array $completedLessonIds = []): array
    {
        if (empty($lessons)) {
            return [];
        }

        $mappedLessons = [];

        foreach ($lessons as $index => $lesson) {
            $status = "locked";

            // First lesson is always available
            if ($index === 0) {
                $status = in_array($lesson->id, $completedLessonIds) ? "completed" : "available";
            }
            // Subsequent lessons require previous lesson completion
            elseif ($index > 0) {
                $previousLesson = $lessons[$index - 1];
                if (in_array($previousLesson->id, $completedLessonIds)) {
                    $status = in_array($lesson->id, $completedLessonIds) ? "completed" : "available";
                }
            }

            $mappedLessons[] = (object) [
                "id" => $lesson->id ?? null,
                "title" => $lesson->title ?? "Aula",
                "slug" => $lesson->slug ?? str_slug($lesson->title ?? "aula-{$index}"),
                "description" => $lesson->description ?? "",
                "video_url" => $lesson->video_url ?? null,
                "pdf_url" => $lesson->pdf_url ?? null,
                "reward" => $lesson->reward ?? 0,
                "order" => ($index + 1),
                "status" => $status
            ];
        }

        return $mappedLessons;
    }

/**
     * Module Review - Show module completion review page
     *
     * Displays a comprehensive review of a completed module with:
     * - Completion congratulations message
     * - Total reward earned
     * - Interactive action buttons (game, tip, test results, evaluate)
     * - 5-star rating system
     * - List of all completed lessons with review options
     * - Call-to-action to explore more modules
     *
     * @param array $params Route parameters containing 'slug'
     * @return void
     * @throws \Exception When slug is missing or module not found
     */
    public function moduleReview(array $params): void
    {
        try {
            // Extract and validate slug parameter
            $slug = $params['slug'] ?? null;
            if (!$slug) {
                throw new \Exception("Slug do módulo não fornecido");
            }

            $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

            // Load module from database
            $module = (new \Source\Models\System\Module\ModelModule())
                ->find("slug = :slug", "slug={$slug}")
                ->fetch();

            if (!$module) {
                throw new \Exception("Módulo não encontrado: {$slug}");
            }

            // Load all lessons for this module
            $allLessons = (new \Source\Models\System\Lesson\ModelLesson())
                ->find("module_id = :mid", "mid={$module->id}")
                ->order("ord ASC")
                ->fetch(true);

            // Load student's completed lessons for this module
            $completedLessons = (new \Source\Models\System\Lesson\ModelLessonCompletion())
                ->find("student_id = :sid AND lesson_id IN (SELECT id FROM lessons WHERE module_id = :mid)",
                       "sid={$this->student->id}&mid={$module->id}")
                ->fetch(true);

            // Map lessons with status and completion data
            $mappedLessons = [];
            if (!empty($allLessons)) {
                $completedLessonIds = [];
                $completionMap = [];
                if (!empty($completedLessons)) {
                    foreach ($completedLessons as $completion) {
                        $completedLessonIds[] = $completion->lesson_id;
                        $completionMap[$completion->lesson_id] = $completion;
                    }
                }

                foreach ($allLessons as $lesson) {
                    $isCompleted = in_array($lesson->id, $completedLessonIds);
                    $completion = $completionMap[$lesson->id] ?? null;
                    $mappedLessons[] = (object) [
                        'id' => $lesson->id,
                        'title' => $lesson->title ?? 'Aula',
                        'description' => $lesson->description ?? '',
                        'slug' => $lesson->slug ?? str_slug($lesson->title ?? 'aula'),
                        'video_url' => $lesson->video_url ?? null,
                        'pdf_url' => $lesson->pdf_url ?? null,
                        'duration' => $lesson->duration ?? '30min',
                        'reward' => $lesson->reward ?? 0,
                        'is_completed' => $isCompleted,
                        'completed_at' => $completion ? $completion->completed_at : null
                    ];
                }
            }

            // Load student's test result for this module
            $testResult = (new \Source\Models\System\Tests\ModelTestAttempt())
                ->find("student_id = :sid AND module_id = :mid",
                       "sid={$this->student->id}&mid={$module->id}")
                ->order("created_at DESC")
                ->limit(1)
                ->fetch();

            // Load questions to determine if test is locked
            $testQuestions = (new \Source\Models\System\Tests\ModelTest())
                ->buscarPorModulo($module->id);
            $questionCount = !empty($testQuestions) ? count($testQuestions) : 0;

            // Determine if test is locked (more than 1 question and not all lessons completed)
            $testLocked = false;
            if ($questionCount > 1) {
                $completedCount = 0;
                foreach ($mappedLessons as $lesson) {
                    if ($lesson->is_completed) {
                        $completedCount++;
                    }
                }
                $totalLessons = count($mappedLessons);
                $testLocked = ($completedCount !== $totalLessons);
            }

            // Log access
            $this->logger->log("Module review accessed", [
                "slug" => $slug,
                "module_id" => $module->id,
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null,
                "lessons_count" => count($mappedLessons),
                "test_completed" => !empty($testResult),
                "test_locked" => $testLocked,
                "question_count" => $questionCount
            ], "info");

            // Render module review view
            echo $this->view->render("modulo-review", [
                "head" => "",
                "user" => $this->student,
                "guardian" => $this->guardian,
                "student" => $this->student,
                "module_slug" => $slug,
                // Module metadata
                "module_title" => htmlspecialchars($module->title ?? 'Módulo'),
                "module_order" => $module->ordination ?? 1,
                "module_reward" => intval($module->reward ?? 0),
                "module_description" => htmlspecialchars($module->bncc_objectives ?? ''),
                // Lessons data
                "lessons" => $mappedLessons,
                "lessons_count" => count($mappedLessons),
                // Test result
                "test_result" => $testResult,
                "test_locked" => $testLocked,
                "test_question_count" => $questionCount
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Module review loading error", [
                "slug" => $slug ?? "unknown",
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar revisão do módulo. Tente novamente.");
            redirect("/app/modulos");
        }
    }

    /**
     * Module - Backward compatibility endpoint
     *
     * Redirects to listLessons for compatibility with existing routes
     *
     * @param array $params Route parameters
     * @return void
     */
    public function module(array $params = []): void
    {
        $this->listLessons($params);
    }
}
