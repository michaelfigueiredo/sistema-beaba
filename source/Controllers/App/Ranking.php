<?php

namespace Source\Controllers\App;

use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Lesson\ModelLessonCompletion;
use Source\Models\System\Lesson\ModelLesson;
use Source\Models\System\Tests\ModelTestAttempt;
use Source\Models\System\Tests\ModelTest;
use Source\Models\System\Wallet\ModelWallet;

/**
 * Ranking Controller
 *
 * Gerencia apresentação do ranking de estudantes com dados reais do banco.
 *
 * @package Source\Controllers\App
 */
class Ranking extends App
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Index - Show ranking page
     *
     * Displays the student ranking with real data from database.
     *
     * @return void
     */
    public function index(): void
    {
        // Load real data from database
        $topStudents = $this->getTopStudentsFromDatabase(20);

        // Debug logging
        $this->logger->log("Ranking - Index called", [
            "top_students_count" => count($topStudents),
            "current_user_id" => $this->student ? $this->student->id : null,
            "current_user_name" => $this->student ? $this->student->name : null
        ], "debug");

        // Log first student data if exists
        if (!empty($topStudents)) {
            $firstStudent = $topStudents[0];
            $this->logger->log("Ranking - First student data", [
                "id" => $firstStudent->id ?? null,
                "name" => $firstStudent->name ?? null,
                "progress" => $firstStudent->progress ?? null,
                "lessons_completed" => $firstStudent->lessons_completed ?? null,
                "tests_passed" => $firstStudent->tests_passed ?? null,
                "total_points" => $firstStudent->total_points ?? null
            ], "debug");
        }

        // Render ranking view
        echo $this->view->render("ranking", [
            "head" => "",
            "user" => $this->student,
            "guardian" => $this->guardian,
            "student" => $this->student,
            "current_user_id" => $this->student ? $this->student->id : null,
            "ranking_list" => $topStudents
        ]);
    }

    /**
     * Get top students from database
     *
     * Busca e ordena estudantes por:
     * 1. Progresso Geral (descendente)
     * 2. Saldo total (descendente)
     * 3. Aulas completadas (descendente)
     *
     * @param int $limit Número de estudantes a retornar
     * @return array Array de objetos com dados dos estudantes
     */
    private function getTopStudentsFromDatabase(int $limit = 20): array
    {
        try {
            // Buscar todos os estudantes ativos
            $students = (new ModelStudent())
                ->find("deleted_at IS NULL", "")
                ->fetch(true);

            $this->logger->log("Ranking - Students fetched", [
                "count" => is_array($students) ? count($students) : 0,
                "students_empty" => empty($students)
            ], "debug");

            if (!$students) {
                $this->logger->log("Ranking - No students found", [], "warning");
                return [];
            }

            // Enriquecer dados de cada estudante
            $studentsData = [];
            foreach ($students as $student) {
                $studentsData[] = $this->buildStudentRankingData($student);
            }

            // Ordenar por: progresso DESC, pontos DESC, aulas DESC
            usort($studentsData, function ($a, $b) {
                // Progresso (descendente)
                if ($a->progress !== $b->progress) {
                    return $b->progress <=> $a->progress;
                }
                // Pontos (descendente)
                if ($a->total_points !== $b->total_points) {
                    return $b->total_points <=> $a->total_points;
                }
                // Aulas (descendente)
                return $b->lessons_completed <=> $a->lessons_completed;
            });

            // Atribuir posições
            foreach ($studentsData as $index => &$student) {
                $student->position = $index + 1;
            }

            // Retornar apenas os top N
            return array_slice($studentsData, 0, $limit);
        } catch (\Exception $e) {
            $this->logger->log("Ranking load error", ["error" => $e->getMessage()], "error");
            return [];
        }
    }

    /**
     * Build student ranking data
     *
     * Constrói um objeto com todos os dados de ranking de um estudante.
     * Usa a mesma fórmula de progresso do Dashboard: (aulas + testes) / (total aulas + total testes) * 100
     *
     * @param ModelStudent $student
     * @return object Objeto com dados do estudante para ranking
     */
    private function buildStudentRankingData($student): object
    {
        try {
            // Contar aulas completadas
            $lessonsCompletedArray = (new ModelLessonCompletion())
                ->find("student_id = :sid", "sid={$student->id}")
                ->fetch(true) ?? [];
            $lessonsCompleted = count($lessonsCompletedArray);

            // Contar testes/provas aprovadas
            $testsPassedArray = (new ModelTestAttempt())
                ->find("student_id = :sid AND passed = :passed", "sid={$student->id}&passed=1")
                ->fetch(true) ?? [];
            $testsPassed = count($testsPassedArray);

            // Buscar saldo da carteira
            $wallet = (new ModelWallet())
                ->findByStudent($student->id);

            $totalPoints = $wallet ? (int)$wallet->balance_ds : 0;

            // ============================================
            // CÁLCULO DE PROGRESSO - MESMO PADRÃO DO DASHBOARD
            // Fórmula: (aulas_completadas + testes_aprovados) / (total_aulas + total_testes) * 100
            // ============================================

            // Contar total de aulas (não deletadas)
            $allLessonsArray = (new ModelLesson())
                ->find("deleted_at IS NULL")
                ->fetch(true) ?? [];
            $allLessons = count($allLessonsArray);

            // Contar total de testes (não deletados)
            $allTestsArray = (new ModelTest())
                ->find("deleted_at IS NULL")
                ->fetch(true) ?? [];
            $allTests = count($allTestsArray);

            // Debug logging para todos os estudantes (apenas para diagnóstico)
            if ($lessonsCompleted > 0 || $testsPassed > 0 || $totalPoints > 0) {
                $this->logger->log("Ranking - Student with data", [
                    "student_id" => $student->id,
                    "student_name" => $student->name,
                    "lessons_completed" => $lessonsCompleted,
                    "tests_passed" => $testsPassed,
                    "total_points" => $totalPoints
                ], "info");
            }

            // Debug logging para o usuário autenticado
            if ($this->student && $this->student->id == $student->id) {
                $this->logger->log("Ranking - Current user data (Michael)", [
                    "student_id" => $student->id,
                    "student_name" => $student->name,
                    "lessons_completed" => $lessonsCompleted,
                    "tests_passed" => $testsPassed,
                    "total_lessons" => $allLessons,
                    "total_tests" => $allTests,
                    "total_points" => $totalPoints,
                    "wallet_id" => $wallet ? $wallet->id : null
                ], "info");
            }

            // Se não temos conteúdo, retorna 0
            $totalContent = $allLessons + $allTests;
            if ($totalContent === 0) {
                $progress = 0;
            } else {
                // Calcular: (aulas + testes aprovados) / (total aulas + total testes) * 100
                $completedContent = $lessonsCompleted + $testsPassed;
                $progress = round(($completedContent / $totalContent) * 100, 1);
            }

            return (object) [
                'id' => (int)$student->id,
                'name' => htmlspecialchars($student->name ?? 'Estudante'),
                'position' => 0, // Será preenchido depois
                'lessons_completed' => (int)$lessonsCompleted,
                'tests_passed' => (int)$testsPassed,
                'total_points' => (int)$totalPoints,
                'progress' => min(100, max(0, $progress)) // Garantir entre 0 e 100
            ];

        } catch (\Exception $e) {
            $this->logger->log("Ranking - Error building student data", [
                "student_id" => $student->id ?? null,
                "error" => $e->getMessage()
            ], "error");

            // Retornar objeto padrão em caso de erro
            return (object) [
                'id' => (int)$student->id,
                'name' => htmlspecialchars($student->name ?? 'Estudante'),
                'position' => 0,
                'lessons_completed' => 0,
                'tests_passed' => 0,
                'total_points' => 0,
                'progress' => 0
            ];
        }
    }

    /**
     * Get user ranking data
     *
     * Busca dados de ranking de um estudante específico.
     *
     * @param int $studentId ID do estudante
     * @return object|null Dados do estudante ou null
     */
    private function getUserRankingData(int $studentId): ?object
    {
        try {
            $student = (new ModelStudent())->findById($studentId);
            if (!$student) {
                return null;
            }

            return $this->buildStudentRankingData($student);
        } catch (\Exception $e) {
            $this->logger->log("User ranking data error", ["error" => $e->getMessage()], "error");
            return null;
        }
    }
}
