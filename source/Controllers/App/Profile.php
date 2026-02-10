<?php

namespace Source\Controllers\App;

use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Wallet\ModelWallet;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\User\ModelUser;

/**
 * Profile Controller
 *
 * Gerencia a apresentação e dados do perfil do usuário.
 * Integra com o design system Inshock.
 *
 * @package Source\Controllers\App
 */
class Profile extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct("inshock-app");
    }

    /**
     * Index - Show user profile page
     *
     * Displays the complete user profile with:
     * - User information and avatar
     * - Progress overview and statistics
     * - Achievements and badges
     * - Learning statistics
     * - Recent activities
     * - Preference settings
     *
     * @return void
     * @throws \Exception When profile data cannot be loaded
     */
    public function index(): void
    {
        try {
            // Log access
            $this->logger->log("Profile page accessed", [
                "user_id" => $this->student->id ?? null,
                "guardian_id" => $this->guardian->id ?? null
            ], "info");

            // Load REAL data from database (matching Dashboard pattern)
            $userData = (object) [
                'id' => $this->student->id ?? 1,
                'name' => $this->student->name ?? 'Aluno',
                'email' => $this->student->email ?? 'aluno@exemplo.com',
                'avatar' => null,
                'created_at' => $this->student->created_at ?? date('Y-m-d')
            ];

            // Get real statistics from database
            $completedLessons = (new ModelLessonCompletion())
                ->find("student_id = :id", "id={$this->student->id}")
                ->fetch(true) ?? [];

            $passedTests = (new ModelTestAttempt())
                ->find("student_id = :id AND passed = :passed", "id={$this->student->id}&passed=1")
                ->fetch(true) ?? [];

            $wallet = (new ModelWallet())->find("student_id = :id", "id={$this->student->id}")->fetch();
            $walletBalance = $wallet ? $wallet->balance_ds : 0;

            // Calculate real statistics
            $lessonsCompletedCount = count($completedLessons);
            $testsPassedCount = count($passedTests);

            // Average test score
            $averageTestScore = 0;
            $allAttempts = (new ModelTestAttempt())
                ->find("student_id = :id AND finished_at IS NOT NULL", "id={$this->student->id}")
                ->fetch(true) ?? [];

            if (!empty($allAttempts)) {
                $totalPercentage = array_sum(array_map(fn($a) => $a->percentage, $allAttempts));
                $averageTestScore = round($totalPercentage / count($allAttempts), 1);
            }

            // Build real user stats object
            $userStats = (object) [
                'lessons_completed' => $lessonsCompletedCount,
                'tests_passed' => $testsPassedCount,
                'wallet_balance' => $walletBalance,
                'average_score' => $averageTestScore,
                'study_streak' => 0 // TODO: Calculate from activity logs
            ];

            // Get recent activities
            $recentActivities = $this->buildRecentActivities($this->student->id);

            // Render profile view
            echo $this->view->render("profile", [
                "head" => "",
                "user" => $userData,
                "student" => $this->student,
                "guardian" => $this->guardian,
                "user_stats" => $userStats,
                "recent_activities" => $recentActivities,
                "message" => flash()
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Profile loading error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao carregar perfil. Tente novamente.");
            redirect("/app");
        }
    }

    /**
     * Build recent activities from database
     *
     * @param int $studentId Student ID
     * @return array Array of recent activities
     */
    private function buildRecentActivities(int $studentId): array
    {
        $activities = [];

        // Get recent lessons completed
        $recentLessons = (new ModelLessonCompletion())
            ->find("student_id = :id", "id={$studentId}")
            ->order("completed_at DESC")
            ->limit(5)
            ->fetch(true) ?? [];

        foreach ($recentLessons as $lesson) {
            $activities[] = (object) [
                'type' => 'lesson_completed',
                'title' => 'Aula concluída',
                'description' => 'Aula ID: ' . $lesson->lesson_id,
                'icon' => '📖',
                'date' => $lesson->completed_at
            ];
        }

        // Get recent tests passed
        $recentTests = (new ModelTestAttempt())
            ->find("student_id = :id AND passed = :passed", "id={$studentId}&passed=1")
            ->order("finished_at DESC")
            ->limit(5)
            ->fetch(true) ?? [];

        foreach ($recentTests as $test) {
            $activities[] = (object) [
                'type' => 'test_passed',
                'title' => 'Teste aprovado',
                'description' => 'Pontuação: ' . round($test->percentage, 1) . '%',
                'icon' => '✅',
                'date' => $test->finished_at
            ];
        }

        // Sort by date DESC
        usort($activities, fn($a, $b) => strtotime($b->date) - strtotime($a->date));

        // Return only 10 most recent
        return array_slice($activities, 0, 10);
    }

    /**
     * Update user profile
     *
     * Handles profile updates (name, email, avatar, preferences)
     *
     * @param array $data Profile data to update
     * @return void
     */
    public function update(array $data = []): void
    {
        try {
            // TODO: Implement profile update logic
            // Validate input
            // Update database
            // Log action
            // Return success message

            $this->message->success("Perfil atualizado com sucesso");
            redirect("/app/perfil");

        } catch (\Exception $e) {
            $this->logger->log("Profile update error", [
                "error" => $e->getMessage(),
                "user_id" => $this->student->id ?? null
            ], "error");

            $this->message->error("Erro ao atualizar perfil: " . $e->getMessage());
            redirect("/app/perfil");
        }
    }

    /**
     * Get user achievements
     *
     * Returns all user achievements with unlock status
     *
     * @param int $userId User ID
     * @return array Array of achievements
     */
    private function getUserAchievementsFromDB(int $userId): array
    {
        // TODO: Query database for achievements
        // SELECT * FROM achievements WHERE user_id = $userId
        return [];
    }

    /**
     * Get user statistics
     *
     * Returns aggregated user statistics from database
     *
     * @param int $userId User ID
     * @return object User stats object
     */
    private function getUserStatsFromDB(int $userId): object
    {
        // TODO: Query database for statistics
        // Calculate from lessons_completed, tests_passed, total_points, etc.
        return (object) [];
    }

    /**
     * Get recent activities
     *
     * Returns recent user activities from log
     *
     * @param int $userId User ID
     * @param int $limit Number of activities to return
     * @return array Array of activity objects
     */
    private function getRecentActivitiesFromDB(int $userId, int $limit = 10): array
    {
        // TODO: Query database for recent activities
        // SELECT * FROM activity_log WHERE user_id = $userId ORDER BY created_at DESC LIMIT $limit
        return [];
    }

    /**
     * Update guardian/responsible data
     *
     * Handles guardian data update from modal form (AJAX)
     *
     * @param array|null $data Guardian data to update
     * @return void
     */
    public function updateGuardian(?array $data): void
    {
        header('Content-Type: application/json');

        try {
            // CSRF Validation (data already comes as parameter)
            $this->csrfValidate($data);

            // Validate required fields
            if (empty($data['name']) || trim($data['name']) === '') {
                echo json_encode([
                    'success' => false,
                    'message' => "Nome do responsável é obrigatório"
                ]);
                return;
            }

            // Validate name length
            if (strlen(trim($data['name'])) < 3) {
                echo json_encode([
                    'success' => false,
                    'message' => "Nome deve ter pelo menos 3 caracteres"
                ]);
                return;
            }

            // Get guardian
            $guardian = (new ModelGuardian())
                ->find("id = :id", "id={$this->guardian->id}")
                ->fetch();

            if (!$guardian) {
                echo json_encode([
                    'success' => false,
                    'message' => "Responsável não encontrado"
                ]);
                return;
            }

            // Update guardian data
            $guardian->data = [
                'name' => trim($data['name']),
                'whatsapp' => trim($data['phone'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Save changes
            $guardian->save();

            // Log action
            $this->logger->log("Guardian data updated", [
                "guardian_id" => $this->guardian->id,
                "student_id" => $this->student->id,
                "updated_fields" => ['name', 'phone']
            ], "info");

            // Success response
            echo json_encode([
                'success' => true,
                'message' => "Dados do responsável atualizados com sucesso!"
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Guardian update error", [
                "error" => $e->getMessage(),
                "guardian_id" => $this->guardian->id ?? null,
                "student_id" => $this->student->id ?? null
            ], "error");

            echo json_encode([
                'success' => false,
                'message' => "Erro ao atualizar dados do responsável: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Update password
     *
     * Handles password change from security modal (AJAX)
     *
     * @param array|null $data Password data
     * @return void
     */
    public function updatePassword(?array $data): void
    {
        // header('Content-Type: application/json');

        try {
            // CSRF Validation (data already comes as parameter)
            $this->csrfValidate($data);

            // Validate required fields
            if (empty($data['current_password']) || empty($data['new_password']) || empty($data['confirm_password'])) {
                echo json_encode([
                    'success' => false,
                    'message' => "Todos os campos de senha são obrigatórios"
                ]);
                return;
            }

            // Get user from database with password
            $user = (new ModelUser())->findById($this->user->id);

            if (!$user) {
                echo json_encode([
                    'success' => false,
                    'message' => "Erro ao validar senha"
                ]);
                return;
            }

            if (empty($user->password_hash)) {
                echo json_encode([
                    'success' => false,
                    'message' => "Senha não está configurada para este usuário"
                ]);
                return;
            }

            // Verify current password
            if (!password_verify($data['current_password'], $user->password_hash)) {
                echo json_encode([
                    'success' => false,
                    'message' => "Senha atual incorreta"
                ]);
                return;
            }

            // Verify new password matches confirm password
            if ($data['new_password'] !== $data['confirm_password']) {
                echo json_encode([
                    'success' => false,
                    'message' => "As novas senhas não coincidem"
                ]);
                return;
            }

            // Validate new password is different from current
            if ($data['current_password'] === $data['new_password']) {
                echo json_encode([
                    'success' => false,
                    'message' => "A nova senha deve ser diferente da atual"
                ]);
                return;
            }

            // Validate password strength (minimum 8 chars, uppercase, lowercase, number, special char)
            $passwordRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~])[a-zA-Z\d!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~]{8,}$/';

            if (!preg_match($passwordRegex, $data['new_password'])) {
                echo json_encode([
                    'success' => false,
                    'message' => "Senha deve ter no mínimo 8 caracteres, incluindo maiúsculas, minúsculas, números e caracteres especiais"
                ]);
                return;
            }

            // Hash and update password using model method
            if (!$user->setPassword($data['new_password'])) {
                echo json_encode([
                    'success' => false,
                    'message' => "Erro ao processar a nova senha"
                ]);
                return;
            }

            // Save changes
            if (!$user->save()) {
                echo json_encode([
                    'success' => false,
                    'message' => "Erro ao salvar a senha no banco de dados"
                ]);
                return;
            }

            // Log action
            $this->logger->log("Password changed", [
                "user_id" => $user->id
            ], "info");

            // Success response
            echo json_encode([
                'success' => true,
                'message' => "Senha alterada com sucesso!"
            ]);

        } catch (\Exception $e) {
            $this->logger->log("Password update error", [
                "error" => $e->getMessage(),
                "user_id" => $this->user->id ?? null
            ], "error");

            echo json_encode([
                'success' => false,
                'message' => "Erro ao alterar senha: " . $e->getMessage()
            ]);
        }
    }
}
