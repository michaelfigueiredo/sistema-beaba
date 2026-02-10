<?php

namespace Source\Controllers\Company;

use Source\Core\Cookie;
use Source\Models\System\User\ModelUser;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Models\System\Progress\ModelStudentProgressOverview;
use Source\Services\Progress\ModuleProgressService;

class Classrooms extends Company
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de turmas (tabela DataTables)
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $classrooms = (new ModelClassroom())
            ->find("deleted_at IS NULL AND school_id = :school_id", "school_id={$this->school->id}")
            ->order("created_at DESC")
            ->fetch(true);

        $classrooms_data = [];
        if(!empty($classrooms)) {
            foreach($classrooms as $classroom) {
                $classroom_data = $classroom->data();
                $classroom_data->students = (new ModelStudent())->find("school_id = :school_id AND classroom_id = :classroom_id", "school_id={$this->school->id}&classroom_id={$classroom->id}")->count() ?? 0;

                $classrooms_data[] = $classroom_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Turmas",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["classrooms"] = $classrooms_data;
        $params["page"] = "classrooms";
        $params["app"] = "classrooms/list";
        $params["message"] = flash();

        echo $this->view->render("classrooms", $params);
    }

    /**
     * Calcula o progresso completo de um aluno seguindo o framework definido
     *
     * @param object $student Objeto do estudante
     * @return array Array com dados de progresso
     */
    private function calculateStudentProgress(object $student): array
    {
        // 1. Pré-carregamento de Dados de Progresso
        $snapshotsByModule = [];
        $snapshotItems = (new ModelProgressSnapshot())->findByStudent((int)$student->id);
        if (!empty($snapshotItems)) {
            foreach ($snapshotItems as $item) {
                $snapshotsByModule[(int)$item->module_id] = $item;
            }
        }

        $overviewByModule = [];
        $overviewItems = (new ModelStudentProgressOverview())->findByStudent((int)$student->id);
        if (!empty($overviewItems)) {
            foreach ($overviewItems as $item) {
                $overviewByModule[(int)$item->module_id] = $item;
            }
        }

        // Busca todos os módulos ativos
        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=active")
            ->order("ordination ASC")
            ->fetch(true);

        if (empty($modules)) {
            return [
                'overall_progress' => 0.0,
                'total_points' => 0,
                'modules_data' => []
            ];
        }

        $moduleProgressService = new ModuleProgressService();
        $totalProgressPercent = 0.0;
        $activeModulesCount = 0;
        $totalPoints = 0;
        $modulesData = [];

        foreach ($modules as $module) {
            $moduleId = (int)$module->id;

            // 2. Para Cada Módulo - Inicialização
            $progressPercent = 0.0;
            $lessonsDone = 0;
            $examsPassed = 0;
            $modulePoints = 0;
            $totalEvents = 0;

            // 3. Extração dos Dados do Snapshot
            if (isset($snapshotsByModule[$moduleId])) {
                $snapshot = $snapshotsByModule[$moduleId];
                $lessonsDone = (int)($snapshot->lessons_done ?? 0);
                $examsPassed = (int)($snapshot->exams_passed ?? 0);
                $modulePoints = (int)($snapshot->total_points ?? 0);
                $progressPercent = (float)($snapshot->progress_percent ?? 0.0);
            }

            // 4. Complementação com Overview
            if (isset($overviewByModule[$moduleId])) {
                $overview = $overviewByModule[$moduleId];
                $totalEvents = (int)($overview->total_events ?? 0);

                // SE totalPoints ainda é 0, usa do overview
                if ($modulePoints === 0) {
                    $modulePoints = (int)($overview->total_points ?? 0);
                }
            }

            // 5. Determinação do Status
            $status = $moduleProgressService->getStatus((int)$student->id, $moduleId);

            // 6. Ajuste Final do Percentual
            if ($status === 'completed') {
                $progressPercent = 100.0;
            }

            // Garante range válido [0.0 - 100.0]
            $progressPercent = max(0.0, min(100.0, $progressPercent));

            // Acumula para cálculo global
            $totalProgressPercent += $progressPercent;
            $activeModulesCount++;
            $totalPoints += $modulePoints;

            // Armazena dados do módulo
            $modulesData[] = [
                'module_id' => $moduleId,
                'module_title' => $module->title,
                'progress_percent' => round($progressPercent, 2),
                'progress_status' => $status,
                'lessons_done' => $lessonsDone,
                'exams_passed' => $examsPassed,
                'total_points' => $modulePoints,
                'total_events' => $totalEvents
            ];
        }

        // 7. Cálculo do Progresso Global
        $overallProgress = $activeModulesCount > 0
            ? round($totalProgressPercent / $activeModulesCount, 2)
            : 0.0;

        return [
            'overall_progress' => $overallProgress,
            'total_points' => $totalPoints,
            'modules_data' => $modulesData
        ];
    }

    /**
     * Detalhes da turma (abre a view com resumo, alunos e ranking)
     */
    public function details(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas turmas da escola do gestor logado
        $classroom = (new ModelClassroom())
            ->find("id = :id AND deleted_at IS NULL AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$classroom) {
            $this->message->error("Turma não encontrada.")->flash();
            redirect("/painel/turmas");
            return;
        }

        $classroom_data = $classroom->data();

        $students = (new ModelStudent())
            ->find("school_id = :school_id AND classroom_id = :classroom_id", "school_id={$this->school->id}&classroom_id={$classroom->id}")
            ->order("name ASC")
            ->fetch(true);

        // Calcula progresso real de cada aluno usando o framework
        $students_data = [];
        $students_ranking_data = [];

        if(!empty($students)) {
            foreach($students as $student) {
                // Calcula progresso completo do aluno
                $progressData = $this->calculateStudentProgress($student);

                // Dados para lista de alunos
                $student_data = [
                    "id" => $student->id,
                    "name" => $student->name,
                    "progress" => $progressData['overall_progress'],
                    "total_points" => $progressData['total_points']
                ];
                $students_data[] = (object)$student_data;

                // Dados para ranking
                $ranking_data = [
                    "student" => $student->name,
                    "score" => $progressData['total_points'],
                    "progress" => $progressData['overall_progress']
                ];
                $students_ranking_data[] = (object)$ranking_data;
            }
        }

        $classroom_data->students = $students_data;

        // Calcula média de progresso da turma
        $avg = 0;
        if (!empty($classroom_data->students)) {
            $avg = round(array_sum(array_map(fn($s) => (float)$s->progress, $classroom_data->students)) / count($classroom_data->students), 2);
        }
        $classroom_data->average_progress = $avg;

        // Ordena ranking por pontuação (score) decrescente
        usort($students_ranking_data, function($a, $b) {
            if ($b->score === $a->score) {
                // Em caso de empate, ordena por progresso
                return $b->progress <=> $a->progress;
            }
            return $b->score <=> $a->score;
        });

        $classroom_data->ranking = $students_ranking_data;

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Turma {$classroom->name}",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;
        $params["classroom"]   = $classroom_data;
        $params["page"]        = "classrooms_view";
        $params["app"]         = "classrooms/view";
        $params["message"]     = flash();

        echo $this->view->render("classrooms_view", $params);
    }

    /**
     * Carrega uma turma
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas turmas da escola do gestor logado
        $classroom = (new ModelClassroom())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$classroom || $classroom->deleted_at) {
            echo json_encode(["success" => false, "message" => "Turma inválida"]);
            return;
        }

        $c = $classroom->data();
        $c->updated_at = date_fmt_br($c->updated_at);
        unset($c->created_at);

        echo json_encode(["success" => true, "classroom" => $c]);
    }

    /**
     * Criação de turma
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $validation = ModelClassroom::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        $classroom = (new ModelClassroom())->bootstrap(
            $this->school->id,
            (string)$data["name"],
            (string)$data["grade_year"]
        );

        if (!$classroom || !$classroom->save()) {
            echo json_encode(["success" => false, "message" => $classroom?->message()->getText() ?? "Falha ao criar turma"]);
            return;
        }

        $this->message->success("Turma criada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Atualização de turma
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) exit();

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas turmas da escola do gestor logado
        $classroom = (new ModelClassroom())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$classroom || $classroom->deleted_at) {
            echo json_encode(["success" => false, "message" => "Turma não encontrada"]);
            return;
        }

        $validation = ModelClassroom::validateData($data, "update");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        $classroom->school_id  = $this->school->id;
        $classroom->name       = (string)$data["name"];
        $classroom->grade_year = (string)$data["grade_year"];

        if (!$classroom->save()) {
            echo json_encode(["success" => false, "message" => $classroom->message()->getText()]);
            return;
        }

        $this->message->success("Turma atualizada com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Exclusão de turma
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas turmas da escola do gestor logado
        $classroom = (new ModelClassroom())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$classroom) {
            echo json_encode(["success" => false, "message" => "Turma não encontrada"]);
            return;
        }

        $total_students = (new ModelStudent())
            ->find("classroom_id = :classroom_id AND school_id = :school_id", "classroom_id={$classroom->id}&school_id={$this->school->id}")
            ->count();

        if($total_students > 0) {
            echo json_encode(["success" => false, "message" => "Você não pode excluir uma turma que tem alunos cadastrados"]);
            return;
        }

        if (!$classroom->destroy()) { // base Model costuma fazer soft delete se houver deleted_at
            echo json_encode(["success" => false, "message" => "Falha ao excluir turma"]);
            return;
        }

        $this->message->success("Turma excluída com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Importação em lote de alunos via CSV
     * 
     * Endpoint: POST /painel/turmas/{id}/importar-alunos
     * Payload: multipart/form-data com arquivo CSV
     * 
     * Formato CSV esperado (com header):
     * nome,matricula,data_nascimento,nome_responsavel,email_responsavel,whatsapp_responsavel
     */
    public function importStudents(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        // if (!parent::csrfValidate($data)) {
        //     exit();
        // }

        // Validar presença do ID da turma
        $classroom_id = filter_var($data["classroom_id"] ?? null, FILTER_VALIDATE_INT);
        if (!$classroom_id) {
            echo json_encode([
                "success" => false, 
                "message" => "ID da turma inválido"
            ]);
            return;
        }

        // Validar existência da turma
        $classroom = (new ModelClassroom())->find(
            "id = :id AND school_id = :school_id AND deleted_at IS NULL",
            "id={$classroom_id}&school_id={$this->school->id}"
        )->fetch();

        if (!$classroom) {
            echo json_encode([
                "success" => false,
                "message" => "Turma não encontrada ou não pertence à sua escola"
            ]);
            return;
        }

        // Validar arquivo enviado
        if (empty($_FILES['students_file']) || $_FILES['students_file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode([
                "success" => false,
                "message" => "Nenhum arquivo foi enviado ou ocorreu erro no upload"
            ]);
            return;
        }

        $file = $_FILES['students_file'];

        // Validar tipo MIME (CSV)
        $allowedMimes = [
            'text/csv',
            'application/csv'
        ];

        if (!in_array($file['type'], $allowedMimes)) {
            echo json_encode([
                "success" => false,
                "message" => "Formato de arquivo inválido. Use CSV."
            ]);
            return;
        }

        // Validar tamanho (máximo 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode([
                "success" => false,
                "message" => "Arquivo muito grande. Máximo: 5MB."
            ]);
            return;
        }

        // Configurações de leitura
        $delimiter = $data['delimiter'] ?? ',';
        $hasHeader = !empty($data['has_header']);

        // Limite de linhas processadas (segurança contra arquivos enormes)
        $maxLines = 500;

        // Abrir arquivo para leitura
        $handle = fopen($file['tmp_name'], 'r');
        if (!$handle) {
            echo json_encode([
                "success" => false,
                "message" => "Não foi possível abrir o arquivo"
            ]);
            return;
        }

        // Pular cabeçalho se existir
        if ($hasHeader) {
            fgetcsv($handle, 0, $delimiter);
        }

        // Contadores e logs
        $totalLines = 0;
        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        // Processar cada linha
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false && $totalLines < $maxLines) {

            $totalLines++;
            $lineNumber = $hasHeader ? $totalLines + 1 : $totalLines;

            // Validar número mínimo de colunas (4 esperadas)
            if (count($row) < 4) {
                $errorCount++;
                $errors[] = [
                    "linha" => $lineNumber,
                    "erro" => "Linha com dados insuficientes (esperado: 4 colunas)"
                ];
                continue;
            }

            // Mapear colunas (ajuste ordem conforme seu CSV)
            $studentName = trim((string)($row[0] ?? ''));
            $enrollment = ModelUser::$ROLE_RESPONSAVEL;
            $guardianName = trim((string)($row[1] ?? ''));
            $guardianEmail = trim((string)($row[2] ?? ''));
            $guardianWhatsapp = trim((string)($row[3] ?? ''));

            // --- Validações da linha ---
            $lineErrors = [];

            if (empty($studentName)) {
                $lineErrors[] = "Nome do aluno obrigatório";
            }

            if (empty($guardianName)) {
                $lineErrors[] = "Nome do responsável obrigatório";
            }

            if (empty($guardianEmail) || !filter_var($guardianEmail, FILTER_VALIDATE_EMAIL)) {
                $lineErrors[] = "E-mail do responsável inválido";
            }

            // Se houver erros de validação, pular linha
            if (!empty($lineErrors)) {
                $errorCount++;
                $errors[] = [
                    "linha" => $lineNumber,
                    "aluno" => $studentName,
                    "erro" => implode("; ", $lineErrors)
                ];
                continue;
            }

            // --- Criar/buscar usuário responsável ---
            $guardianUser = (new ModelUser())->findByEmail($guardianEmail);
            if (!$guardianUser) {
                // Criar novo usuário responsável
                $tmpPassword = generatePasswordModel(); // Helper do projeto

                $guardianUser = (new ModelUser())->bootstrap(
                    $guardianName,
                    $enrollment,
                    $guardianEmail,
                    $tmpPassword,
                    false
                );

                if (!$guardianUser->save()) {
                    $errorCount++;
                    $msg = $guardianUser && $guardianUser->message() 
                        ? $guardianUser->message()->getText() 
                        : "Falha ao criar responsável";
                    $errors[] = [
                        "linha" => $lineNumber,
                        "aluno" => $studentName,
                        "erro" => $msg
                    ];
                    continue;
                }

                // Vincular à escola
                $schoolUser = (new ModelSchoolUser())->bootstrap(
                    $guardianUser->id,
                    $this->school->id
                );

                if (!$schoolUser->save()) {
                    // Rollback: remover usuário criado
                    $guardianUser->destroy();
                    $errorCount++;
                    $errors[] = [
                        "linha" => $lineNumber,
                        "aluno" => $studentName,
                        "erro" => "Falha ao vincular responsável à escola"
                    ];
                    continue;
                }

                // (Opcional) Enfileirar e-mail com senha temporária
                // (new Email())->bootstrap(...)->queue();

            } else {

                // Verificar vínculo escola existente
                $schoolUser = (new ModelSchoolUser())->find(
                    "user_id = :user_id AND school_id = :school_id",
                    "user_id={$guardianUser->id}&school_id={$this->school->id}"
                )->fetch();

                if (!$schoolUser) {
                    $schoolUser = (new ModelSchoolUser())->bootstrap(
                        $guardianUser->id,
                        $this->school->id
                    );

                    if (!$schoolUser->save()) {
                        $errorCount++;
                        $errors[] = [
                            "linha" => $lineNumber,
                            "aluno" => $studentName,
                            "erro" => "Falha ao vincular responsável à escola"
                        ];
                        continue;
                    }
                }
            }

            // --- Criar aluno ---
            $student = (new ModelStudent())->bootstrap(
                $this->school->id,
                $studentName,
                $classroom_id
            );

            if (!$student || !$student->save()) {
                // Rollback: remover usuário se foi criado nesta iteração
                $errorCount++;
                $msg = $student && $student->message() 
                    ? $student->message()->getText() 
                    : "Falha ao criar aluno";
                $errors[] = [
                    "linha" => $lineNumber,
                    "aluno" => $studentName,
                    "erro" => $msg
                ];
                continue;
            }

            // --- Criar registro de Guardian (vínculo aluno-responsável) ---
            $guardian = (new ModelGuardian())->bootstrap(
                $guardianUser->id,
                $student->id,
                $guardianName,
                $guardianEmail,
                $guardianWhatsapp
            );

            if (!$guardian->save()) {
                // Rollback: remover aluno e usuário (se novo)
                $student->destroy();
                $errorCount++;
                $msg = $guardian->message() 
                    ? $guardian->message()->getText() 
                    : "Falha ao vincular responsável ao aluno";
                $errors[] = [
                    "linha" => $lineNumber,
                    "aluno" => $studentName,
                    "erro" => $msg
                ];
                continue;
            }

            // Sucesso!
            $successCount++;
        }

        fclose($handle);

        // Resposta final
        $response = [
            "success" => $successCount > 0,
            "total" => $totalLines,
            "importados" => $successCount,
            "erros" => $errorCount,
            "detalhes" => $errors
        ];

        if ($successCount > 0) {
            $msg = "{$successCount} aluno(s) importado(s) com sucesso";
            if ($errorCount > 0) {
                $msg .= " ({$errorCount} falha(s))";
            }
            $response["message"] = $msg;
        } else {
            $response["message"] = "Nenhum aluno foi importado. Verifique o arquivo.";
        }

        echo json_encode($response);
    }
}
