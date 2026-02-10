<?php

namespace Source\Controllers\App;

use Source\Controllers\App\App;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Module\ModelModule;

/**
 * Lessons Controller
 *
 * Gerencia reprodução de aulas, progresso do aluno e experiência de aprendizado.
 * Integra com o design system Inshock e rastreamento de engajamento.
 *
 * @package Source\Controllers\App
 */
class Lessons extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct("inshock-app");
    }

    /**
     * Display Lesson - Show lesson video player with metadata
     *
     * Displays a single lesson with:
     * - Video player (with error handling)
     * - Lesson metadata (title, description, reward)
     * - Module context (breadcrumb)
     * - Error handling for missing lessons
     * - Blocking locked lessons
     * - Progress tracking
     *
     * @param array $params Route parameters containing 'slug'
     * @return void
     * @throws \Exception When slug is missing or lesson not found
     */
    public function lesson(array $params): void
    {
        try {
            // Extract and validate slug parameter
            $slug = $params['slug'] ?? null;
            if (!$slug) {
                throw new \Exception("Slug da aula não fornecido");
            }

            $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

            // Load lesson data from database
            $lessonModel = new ModelLesson();
            $lesson = $lessonModel->find("slug = :slug", "slug={$slug}")->limit(1)->fetch();

            if (!$lesson) {
                throw new \Exception("Aula não encontrada");
            }

            // Load module data
            $moduleModel = new ModelModule();
            $module = $moduleModel->find("id = :id", "id={$lesson->module_id}")->limit(1)->fetch();

            if (!$module) {
                throw new \Exception("Módulo não encontrado");
            }

            // Check if lesson is locked and redirect if necessary
            if ($this->isLessonLocked($lesson, $module)) {
                $this->logger->log("Blocked lesson access attempt", [
                    "slug" => $slug,
                    "lesson_id" => $lesson->id,
                    "user_id" => $this->student->id ?? null
                ], "warning");

                $this->message->error("Esta aula ainda está bloqueada. Complete as aulas anteriores primeiro.");
                redirect("/app/modulos/" . $module->slug);
                return;
            }

            // Log access
            $this->logger->log("Lesson accessed", [
                "slug" => $slug,
                "lesson_id" => $lesson->id,
                "module_id" => $module->id,
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null
            ], "info");

            // Extract video ID from video_url (supports Vimeo URLs or direct ID)
            $videoId = $this->extractVimeoId($lesson->video_url);

            // Render lesson view with dynamic data
            echo $this->view->render("lessons", [
                "head" => "",
                "user" => $this->student,
                "guardian" => $this->guardian,
                "student" => $this->student,
                "lesson_slug" => $slug,
                "lesson_id" => $lesson->id,
                // Lesson metadata
                "lesson_title" => $lesson->title ?? "Aula",
                "lesson_description" => $lesson->description ?? "",
                "lesson_reward" => $lesson->reward ?? 0,
                "lesson_order" => $lesson->ord ?? 0,
                // Module context
                "module_id" => $module->id,
                "module_title" => $module->title,
                "module_slug" => $module->slug,
                // Video
                "video_id" => $videoId,
                "video_url" => $lesson->video_url,
                "video_error" => empty($videoId),
                "video_error_message" => empty($videoId) ? "Este vídeo não existe." : null,
                // Metadata
                "lesson_duration" => "12:34",
                "lesson_difficulty" => "Iniciante"
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Lesson loading error", [
                "slug" => $slug ?? "unknown",
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar a aula. Tente novamente.");
            redirect("/app/modulos");
        }
    }

    /**
     * Check if lesson is locked for the current student
     *
     * A lesson is locked if:
     * 1. It's not the first lesson in the module, AND
     * 2. The previous lesson has not been completed
     *
     * @param object $lesson The lesson object to check
     * @param object $module The module object containing the lesson
     * @return bool True if lesson is locked, false otherwise
     */
    private function isLessonLocked(object $lesson, object $module): bool
    {
        // Load all lessons in the module ordered by ordination
        $allLessons = (new ModelLesson())
            ->find("module_id = :mid", "mid={$module->id}")
            ->order("ord ASC")
            ->fetch(true);

        if (empty($allLessons)) {
            return false;
        }

        // Find the current lesson's position
        $currentLessonIndex = null;
        foreach ($allLessons as $index => $l) {
            if ($l->id === $lesson->id) {
                $currentLessonIndex = $index;
                break;
            }
        }

        // First lesson is never locked
        if ($currentLessonIndex === 0) {
            return false;
        }

        // If not found or index is null, deny access (safety check)
        if ($currentLessonIndex === null) {
            return true;
        }

        // Check if previous lesson is completed
        $previousLesson = $allLessons[$currentLessonIndex - 1];
        $completedLessons = (new ModelLessonCompletion())
            ->find("student_id = :sid AND lesson_id = :lid",
                   "sid={$this->student->id}&lid={$previousLesson->id}")
            ->limit(1)
            ->fetch();

        // Lesson is locked if previous lesson is not completed
        return empty($completedLessons);
    }

    /**
     * Extract Vimeo video ID from URL or return the ID if it's already just a number
     *
     * Supports:
     * - Direct ID: "123456789"
     * - Vimeo URL: "https://vimeo.com/123456789"
     * - Vimeo player URL: "https://player.vimeo.com/video/123456789"
     *
     * @param string|null $videoUrl
     * @return string|null
     */
    private function extractVimeoId(?string $videoUrl): ?string
    {
        if (empty($videoUrl)) {
            return null;
        }

        $videoUrl = trim($videoUrl);

        // If it's just a number, return it
        if (is_numeric($videoUrl)) {
            return $videoUrl;
        }

        // Extract from Vimeo URL
        if (preg_match('/vimeo\.com\/(\d+)/i', $videoUrl, $matches)) {
            return $matches[1];
        }

        // Extract from Vimeo player URL
        if (preg_match('/player\.vimeo\.com\/video\/(\d+)/i', $videoUrl, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Record Progress - Mark lesson as completed
     *
     * Handles lesson completion and rewards assignment via AJAX
     *
     * @return void
     */
    public function recordProgress(): void
    {
        try {
            // Get JSON data from request
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data) {
                throw new \Exception("Dados inválidos");
            }

            // Extract and validate required fields
            $lessonSlug = $data['lesson_slug'] ?? null;
            $lessonId = $data['lesson_id'] ?? null;
            $moduleId = $data['module_id'] ?? null;
            $progressPercentage = $data['progress_percentage'] ?? 0;
            $completedAt = $data['completed_at'] ?? date('Y-m-d H:i:s');

            if (!$lessonSlug || !$lessonId || !$moduleId) {
                throw new \Exception("Dados incompletos: lesson_slug, lesson_id, ou module_id ausentes");
            }

            // Validate student is authenticated
            if (!$this->student || !$this->student->id) {
                throw new \Exception("Estudante não autenticado");
            }

            // Load lesson from database to verify it exists and get reward
            $lessonModel = new ModelLesson();
            $lesson = $lessonModel->find("id = :id", "id={$lessonId}")->limit(1)->fetch();

            if (!$lesson) {
                throw new \Exception("Aula não encontrada");
            }

            // Get reward value
            $reward = (int)($lesson->reward ?? 0);

            // 1. Create/update record in lesson_completions table
            $completionModel = new ModelLessonCompletion();
            $existingCompletion = $completionModel->findByStudentLesson(
                $this->student->id,
                $lessonId
            );

            if ($existingCompletion) {
                // Lesson already completed - no need to update
                $saved = true;
                $this->logger->log("Lesson already completed", [
                    "lesson_id" => $lessonId,
                    "student_id" => $this->student->id
                ], "info");
            } else {
                // Create new completion record
                $completion = $completionModel->bootstrap($this->student->id, $lessonId);
                $completion->completed_at = $completedAt;
                $saved = $completion->save();

                if (!$saved) {
                    throw new \Exception("Erro ao salvar conclusão da aula");
                }
            }

            // Log progress
            $this->logger->log("Lesson completion recorded", [
                "lesson_id" => $lessonId,
                "lesson_slug" => $lessonSlug,
                "module_id" => $moduleId,
                "student_id" => $this->student->id,
                "progress_percentage" => $progressPercentage,
                "completed_at" => $completedAt,
                "reward" => $reward
            ], "info");

            // TODO: Implement the following for future enhancements:
            // 2. Award tokens/rewards to wallet based on lesson->reward
            // 3. Unlock next lesson
            // 4. Update engagement metrics
            // 5. Check if all lessons in module are completed (to unlock test)

            // header('Content-Type: application/json');
            echo json_encode([
                "success" => true,
                "message" => "Aula finalizada com sucesso!",
                "lesson_id" => $lessonId,
                "reward" => $reward,
                "completion_date" => $completedAt
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Lesson completion recording error", [
                "error" => $e->getMessage(),
                "student_id" => $this->student->id ?? null
            ], "error");

            // header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => "Erro ao registrar conclusão da aula: " . $e->getMessage()
            ]);
        }
    }
}
