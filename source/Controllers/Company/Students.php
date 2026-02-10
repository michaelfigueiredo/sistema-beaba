<?php
namespace Source\Controllers\Company;

use Source\Core\Cookie;
use Source\Support\Upload;
use Source\Support\Email;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\User\ModelUser;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Progress\ModelProgressSnapshot;
use Source\Models\System\Progress\ModelStudentProgressOverview;
use Source\Services\Progress\ModuleProgressService;

class Students extends Company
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
     * Retorna informações sobre o plano atual da escola.
     *
     * @return object|null Objeto com informações do plano ou null se não encontrado
     */
    private function getSchoolPlanInfo(): ?object
    {
        // Buscar licença ativa da escola
        $license = (new \Source\Models\System\License\ModelLicense())->findBySchool($this->school);

        if (!$license) {
            return null;
        }

        // Buscar o plano associado à licença
        $plan = (new \Source\Models\System\Plans\ModelPlans())->findById($license->plan_id);

        if (!$plan) {
            return null;
        }

        // Contar quantos alunos ativos a escola já possui
        $currentStudentsCount = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->count();

        $studentsLimit = (int)$plan->students;
        $remainingSlots = max(0, $studentsLimit - $currentStudentsCount);
        $usagePercentage = $studentsLimit > 0 ? round(($currentStudentsCount / $studentsLimit) * 100, 2) : 0;

        return (object)[
            'plan_name' => $plan->name,
            'students_limit' => $studentsLimit,
            'students_current' => $currentStudentsCount,
            'students_remaining' => $remainingSlots,
            'usage_percentage' => $usagePercentage,
            'is_limit_reached' => $currentStudentsCount >= $studentsLimit
        ];
    }

    /**
     * Valida se a escola ainda pode cadastrar mais alunos baseado no limite do plano.
     *
     * @return bool|string Retorna true se pode cadastrar, ou string com mensagem de erro
     */
    private function validateStudentLimit(): bool|string
    {
        // Buscar licença ativa da escola
        $license = (new \Source\Models\System\License\ModelLicense())->findBySchool($this->school);

        if (!$license) {
            return "Esta escola não possui uma licença ativa. Entre em contato com o administrador.";
        }

        // Buscar o plano associado à licença
        $plan = (new \Source\Models\System\Plans\ModelPlans())->findById($license->plan_id);

        if (!$plan) {
            return "Plano não encontrado. Entre em contato com o administrador.";
        }

        // Contar quantos alunos ativos a escola já possui
        $currentStudentsCount = (new ModelStudent())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$this->school->id}")
            ->count();

        // Verificar se o limite foi atingido
        $studentsLimit = (int)$plan->students;

        if ($currentStudentsCount >= $studentsLimit) {
            return "Limite de alunos atingido! O plano '{$plan->name}' permite até {$studentsLimit} aluno(s). " .
                   "Atualmente você possui {$currentStudentsCount} aluno(s) cadastrado(s). " .
                   "Para cadastrar mais alunos, faça upgrade do seu plano.";
        }

        return true;
    }

    /**
     * Calcula quantos módulos o aluno completou
     * Um módulo é considerado completo quando todas as aulas foram assistidas
     * e o teste foi executado (independente de aprovação)
     *
     * @param int $studentId
     * @return int Número de módulos completados
     */
    private function calculateCompletedModules(int $studentId): int
    {
        // Busca todos os módulos ativos
        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=" . ModelModule::$STATUS_ACTIVE)
            ->fetch(true);

        if (empty($modules)) {
            return 0;
        }

        $completedCount = 0;

        foreach ($modules as $module) {
            if ($this->moduleProgressService->isModuleCompleted($studentId, (int)$module->id)) {
                $completedCount++;
            }
        }

        return $completedCount;
    }

    /**
     * Calcula o progresso geral de um aluno baseado em todos os módulos ativos
     * Utiliza a mesma lógica do Dashboard para consistência
     *
     * Fluxo de Cálculo:
     * 1. Pré-carregamento de snapshots e overview
     * 2. Para cada módulo: inicialização de variáveis
     * 3. Extração de dados do snapshot
     * 4. Complementação com overview
     * 5. Determinação do status
     * 6. Ajuste final do percentual
     * 7. Cálculo do progresso global
     *
     * @param int $studentId
     * @return float Percentual de progresso geral (0-100)
     */
    private function calculateStudentProgress(int $studentId): float
    {
        // Busca todos os módulos ativos ordenados pela sequência didática
        $modules = (new ModelModule())
            ->find("status = :status AND deleted_at IS NULL", "status=" . ModelModule::$STATUS_ACTIVE)
            ->order("ordination ASC")
            ->fetch(true);

        if (empty($modules)) {
            return 0.0;
        }

        // 1. Pré-carregamento de Dados de Progresso
        // Carrega snapshots do estudante (indexados por module_id)
        $snapshotsByModule = [];
        $snapshotItems = (new ModelProgressSnapshot())->findByStudent($studentId);

        if (!empty($snapshotItems)) {
            foreach ($snapshotItems as $snapshotItem) {
                $snapshotsByModule[(int)$snapshotItem->module_id] = $snapshotItem;
            }
        }

        // Carrega overview agregado (indexado por module_id)
        $overviewByModule = [];
        $overviewItems = (new ModelStudentProgressOverview())->findByStudent($studentId);

        if (!empty($overviewItems)) {
            foreach ($overviewItems as $overviewItem) {
                $overviewByModule[(int)$overviewItem->module_id] = $overviewItem;
            }
        }

        $totalProgressPercent = 0.0;
        $activeModulesCount = 0;

        foreach ($modules as $module) {
            $moduleId = (int)$module->id;

            // 2. Para Cada Módulo - Inicialização
            $progressPercent = 0.0;
            $lessonsDone = 0;
            $examsPassed = 0;
            $totalPoints = 0;
            $totalEvents = 0;

            // 3. Extração dos Dados do Snapshot
            $snapshot = $snapshotsByModule[$moduleId] ?? null;
            if ($snapshot) {
                $lessonsDone = (int)($snapshot->lessons_done ?? 0);
                $examsPassed = (int)($snapshot->exams_passed ?? 0);
                $totalPoints = (int)($snapshot->total_points ?? 0);
                $progressPercent = (float)($snapshot->progress_percent ?? 0.0);
            }

            // 4. Complementação com Overview
            $overview = $overviewByModule[$moduleId] ?? null;
            if ($overview) {
                $totalEvents = (int)($overview->total_events ?? 0);

                // SE totalPoints ainda é 0, usa o valor do overview
                if ($totalPoints === 0) {
                    $totalPoints = (int)($overview->total_points ?? 0);
                }
            }

            // 5. Determinação do Status
            $status = $this->moduleProgressService->getStatus($studentId, $moduleId);

            // 6. Ajuste Final do Percentual
            // Força 100% APENAS quando o módulo está realmente completed
            if ($status === 'completed') {
                $progressPercent = 100.0;
            }

            // Garante range válido [0.0 - 100.0]
            $progressPercent = max(0.0, min(100.0, $progressPercent));

            // 7. Cálculo do Progresso Global
            $totalProgressPercent += $progressPercent;
            $activeModulesCount++;
        }

        return $activeModulesCount > 0
            ? round($totalProgressPercent / $activeModulesCount, 2)
            : 0.0;
    }

    /**
     * Students list (DataTables-ready)
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Filtra apenas alunos da escola do gestor logado
        $students = (new ModelStudent())
            ->find("deleted_at IS NULL AND school_id = :school_id", "school_id={$this->school->id}")
            ->order("created_at DESC")
            ->fetch(true);

        $students_data = [];
        if(!empty($students)) {
            foreach ($students as $student) {
                $student_data = $student->data();

                // Calcula o progresso real do aluno baseado nos módulos
                $student_data->progress = $this->calculateStudentProgress((int)$student->id);

                $student_data->school = (new ModelSchool())->findById($student->school_id)->name;
                $student_data->classroom = (new ModelClassroom())->findById($student->classroom_id)->name;

                $students_data[] = $student_data;
            }
        }


        // Dados fake de turmas (para filtros e modal)
        $classrooms = (new ModelClassroom())
            ->find("deleted_at IS NULL AND school_id = :school_id", "school_id={$this->school->id}")
            ->fetch(true);

        $classrooms_data = [];
        if(!empty($classrooms)) {
            foreach ($classrooms as $classroom) {
                $classroom_data = $classroom->data();
                unset(
                    $classroom_data->school_id,
                    $classroom_data->created_at,
                    $classroom_data->updated_at,
                    $classroom_data->deleted_at
                );
                $classrooms_data[] = $classroom_data;
            }
        }

        // Buscar informações do plano atual da escola
        $planInfo = $this->getSchoolPlanInfo();

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Alunos",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;
        $params["students"]    = $students_data;
        $params["classrooms"]  = $classrooms_data;
        $params["plan_info"]   = $planInfo;
        $params["page"]        = "students";
        $params["app"]         = "students/list";
        $params["message"]     = flash();

        echo $this->view->render("students", $params);
    }

    /**
     * Student details (profile-like page)
     */
    public function details(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas alunos da escola do gestor logado
        $student = (new ModelStudent())
            ->find("id = :id AND deleted_at IS NULL AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            $this->message->error("Aluno não encontrado.")->flash();
            redirect("/painel/alunos");
            return;
        }

        $student_data = $student->data();
        $student_data->classroom = (new ModelClassroom())->findById($student_data->classroom_id)->name;
        $student_data->guardian = (new ModelGuardian())->findByStudent($student_data->id)->name;

        // Calcula estatísticas reais de progresso do aluno
        $completedModules = $this->calculateCompletedModules((int)$student_data->id);
        $currentProgress = $this->calculateStudentProgress((int)$student_data->id);

        $student_data->stats = (object)[
            "enrolled_since" => date_fmt_br($student_data->created_at ?? date("Y-m-d H:i:s")),
            "completed_courses" => $completedModules,
            "current_progress"  => $currentProgress
        ];

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Aluno {$student->name}",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"]        = Cookie::has($this->lgpd_key);
        $params["template"]    = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"]        = $this->user;
        $params["student"]     = $student_data;
        $params["page"]        = "students_view";
        $params["app"]         = "students/view";
        $params["message"]     = flash();

        echo $this->view->render("students_view", $params);
    }

    /**
     * Load a student (AJAX)
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas alunos da escola do gestor logado
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$student || $student->deleted_at) {
            echo json_encode(["success" => false, "message" => "Aluno inválido"]);
            return;
        }

        $s = $student->data();
        $s->updated_at = date_fmt_br($s->updated_at);
        unset($s->created_at);

        $guardian = (new ModelGuardian())->findByStudent($student->id);
        if ($guardian) {
            $s->guardian = $guardian->data();
        }

        echo json_encode(["success" => true, "student" => $s]);
    }

    /**
     * Create student (AJAX)
     */
    public function create(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        if (!parent::csrfValidate($data)) {
            exit();
        }

        // Optional empty avatar handling
        if (isset($data["avatar"]) && trim((string)$data["avatar"]) === "") {
            $data["avatar"] = null;
        }

        $validation = ModelStudent::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        // Validar limite de alunos baseado no plano da escola
        $limitValidation = $this->validateStudentLimit();
        if ($limitValidation !== true) {
            echo json_encode(["success" => false, "message" => $limitValidation]);
            return;
        }

        // Exemplo em StudentController::create() ou ::update()
        if (!empty($_FILES['avatar']['tmp_name'])) {
            // Validar tipo MIME
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($_FILES['avatar']['type'], $allowed)) {
                echo json_encode(["success" => false, "message" => "Formato de imagem inválido."]);
                return;
            }

            // Validar tamanho (ex: máximo 2MB)
            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                echo json_encode(["success" => false, "message" => "Imagem muito grande (máx. 2MB)."]);
                return;
            }

            // Usar classe de Upload (se existir na estrutura Support)
            /** @var Upload $upload */
            $upload = new Upload();
            $avatar_path = $upload->image($_FILES['avatar'], "stundent-" . str_slug((string)$data["name"]) . "-" . uniqid(), 500);
            if (!$avatar_path) {
                echo json_encode(["success" => false, "message" => $upload->message()]);
                return;
            }

            // Salvar caminho no banco
            $student_avatar = $avatar_path;
        }

        $student = (new ModelStudent())->bootstrap(
            $this->school->id,
            (string)$data["name"],
            (int)$data["classroom_id"],
            $student_avatar ?? null
        );

        if (!$student || !$student->save()) {
            echo json_encode(["success" => false, "message" => $student->message()->getText() ?? "Falha ao criar aluno"]);
            return;
        }

        // --- Salvar/vincular responsável do aluno ---
        // Pré-condição: $student já salvo com $student->id válido

        // 1) Sanitiza/valida payload de responsável
        $guardianArr = $data["guardian"] ?? null;
        if (empty($guardianArr) || !is_array($guardianArr)) {
            echo json_encode(["success" => false, "message" => "Dados do responsável ausentes."]);
            return;
        }

        $gName  = trim((string)($guardianArr["name"] ?? ""));
        $gEmail = trim((string)($guardianArr["email"] ?? ""));
        $gWhats = trim((string)($guardianArr["whatsapp"] ?? ""));

        // Validações mínimas de domínio (evita inserir lixo)
        if ($gName === "" || $gEmail === "" || !filter_var($gEmail, FILTER_VALIDATE_EMAIL)) {
            // Se falhar, remove o aluno recém-criado para manter consistência
            $student->destroy();
            echo json_encode(["success" => false, "message" => "Nome ou e-mail do responsável inválido."]);
            return;
        }

        // 2) Resolve usuário do responsável (reutiliza por e-mail, ou cria novo)
        $guardianUserModel = new ModelUser();
        $guardianUser = $guardianUserModel->findByEmail($gEmail);

        // Se não existir usuário para este e-mail, criar com ROLE_RESPONSAVEL
        if (!$guardianUser) {
            // Gera senha temporária segura (política pode ser ajustada conforme seu projeto)
            $tmpPassword = generatePasswordModel();

            // ModelUser::bootstrap(string $role, string $email, ?string $password = null, bool $two_factor_enabled = false)
            $guardianUser = (new ModelUser())->bootstrap(
                $gName,
                ModelUser::$ROLE_RESPONSAVEL,
                $gEmail,
                $tmpPassword,
                false
            );

            // Tenta persistir novo usuário "responsável"
            if (!$guardianUser->save()) {
                // Rollback do aluno para não deixar registro órfão
                $student->destroy();
                $msg = $guardianUser && $guardianUser->message() ? ($guardianUser->message()->getText() ?? "Falha ao criar responsável") : "Falha ao criar responsável";
                echo json_encode(["success" => false, "message" => $msg]);
                return;
            }

            $schoolUser = (new ModelSchoolUser())->bootstrap(
                $guardianUser->id,
                $this->school->id
            );


            if(!$schoolUser->save()) {

                // Rollback de consistência: remove aluno e usuário recém-criado (quando criado agora)
                // Obs.: Se $guardianUser já existia antes, evite destruir o usuário compartilhado.
                if (isset($tmpPassword)) { // heurística simples para saber se criamos agora
                    $guardianUser->destroy();
                }
                $student->destroy();

                $msg = $schoolUser && $schoolUser->message() ? ($schoolUser->message()->getText() ?? "Falha ao salvar responsável") : "Falha ao salvar responsável";
                echo json_encode(["success" => false, "message" => $msg]);
                return;
            }

            // Envia e-mail de boas-vindas para o responsável com a senha temporária
            $this->sendWelcomeEmailGuardian($guardianUser, $tmpPassword, $gName);
        }

        // 3) Criar/atualizar vínculo em guardians
        // Assunção de assinatura de bootstrap do ModelGuardian:
        // bootstrap(int $userId, int $studentId, string $name, string $email, ?string $whatsapp)
        // Se a ordem no seu ModelGuardian for diferente, ajuste abaixo.
        $guardianModel = new ModelGuardian();

        // Caso deseje evitar duplicidade para o mesmo aluno, você pode tentar localizar antes:
        // $existingGuardian = $guardianModel->find("student_id = :s", "s={$student->id}")->fetch();
        // if ($existingGuardian) { ... atualizar ... } else { ... criar ... }

        $guardian = $guardianModel->bootstrap(
            (int)$guardianUser->id,    // user_id (FK para users)
            (int)$student->id,         // student_id (FK para students)
            $gName,                    // name
            $gEmail,                   // email
            $gWhats !== "" ? $gWhats : null // whatsapp (nullable)
        );

        if (!$guardian || !$guardian->save()) {
            // Rollback de consistência: remove aluno e usuário recém-criado (quando criado agora)
            // Obs.: Se $guardianUser já existia antes, evite destruir o usuário compartilhado.
            if (isset($tmpPassword)) { // heurística simples para saber se criamos agora
                $guardianUser->destroy();
            }
            $student->destroy();

            $msg = $guardian && $guardian->message() ? ($guardian->message()->getText() ?? "Falha ao salvar responsável") : "Falha ao salvar responsável";
            echo json_encode(["success" => false, "message" => $msg]);
            return;
        }

        // --- Sucesso: responsável vinculado ao aluno ---
        // Você pode seguir com o fluxo normal do create/update do aluno.
        $this->message->success("Aluno criado com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * edit function
     *
     * @param array $data
     * @return void
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        // if (!parent::csrfValidate($data)) {
        //     echo json_encode(["success" => false, "message" => "Token de segurança inválido"]);
        //     return;
        // }

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas alunos da escola do gestor logado
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$student || $student->deleted_at) {
            echo json_encode(["success" => false, "message" => "Aluno não encontrado"]);
            return;
        }

        // Normalize optional avatar input
        if (array_key_exists("avatar", $data) && trim((string)$data["avatar"]) === "") {
            $data["avatar"] = null;
        }

        $validation = ModelStudent::validateData($data, "update");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        $student->name         = (string)$data["name"];
        $student->classroom_id = (string)$data["classroom_id"];

        // --- Upload de avatar (se enviado) ---
        if (!empty($_FILES['avatar']['tmp_name'])) {
            // Validar tipo MIME
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($_FILES['avatar']['type'], $allowed)) {
                echo json_encode(["success" => false, "message" => "Formato de imagem inválido."]);
                return;
            }

            // Validar tamanho (máximo 2MB)
            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                echo json_encode(["success" => false, "message" => "Imagem muito grande (máx. 2MB)."]);
                return;
            }

            // Remover avatar antigo se existir
            if (!empty($student->avatar)) {
                $oldAvatarPath = CONF_UPLOAD_DIR . "/" . $student->avatar;
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }

                // Limpar miniaturas
                $thumb = new \Source\Support\Thumb();
                $thumb->flush($student->avatar);
            }

            // Upload da nova imagem
            /** @var Upload $upload */
            $upload = new Upload();
            $avatar_path = $upload->image(
                $_FILES['avatar'],
                "student-" . str_slug((string)$data["name"]) . "-" . uniqid(),
                500
            );

            if (!$avatar_path) {
                echo json_encode(["success" => false, "message" => $upload->message()]);
                return;
            }

            $student->avatar = $avatar_path;
        }

        if (!$student->save()) {
            echo json_encode(["success" => false, "message" => $student->message()->getText()]);
            return;
        }

        

        // --- Processar dados do responsável ---
        $guardianArr = $data["guardian"] ?? null;
        if (empty($guardianArr) || !is_array($guardianArr)) {
            echo json_encode(["success" => false, "message" => "Dados do responsável ausentes."]);
            return;
        }

        $gName  = trim((string)($guardianArr["name"] ?? ""));
        $gEmail = trim((string)($guardianArr["email"] ?? ""));
        $gWhats = trim((string)($guardianArr["whatsapp"] ?? ""));

        // Validações de domínio
        if ($gName === "" || $gEmail === "" || !filter_var($gEmail, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["success" => false, "message" => "Nome ou e-mail do responsável inválido."]);
            return;
        }

        // --- Buscar responsável atual vinculado ao aluno ---
        $guardian = (new ModelGuardian())->find(
            "student_id = :student_id",
            "student_id={$student->id}"
        )->fetch();

        // Determinar se é atualização ou criação baseado no Guardian existente
        $guardianUser = (new ModelUser())->findById($guardian->user_id);
        $guardianUser->name = $gName;
        $guardianUser->email = $gEmail;


        if(!$guardianUser->save()) {

            var_dump($guardianUser->fail());

            echo json_encode(["success" => false, "message" => $guardianUser->message()->getText()]);
            return;
        }

        $guardian->name     = $gName;
        $guardian->email    = $gEmail;
        $guardian->whatsapp = $gWhats;

        if (!$guardian->save()) {
            $msg = $guardian->message() 
                ? $guardian->message()->getText() 
                : "Falha ao salvar dados do responsável";
            echo json_encode(["success" => false, "message" => $msg]);
            return;
        }

        $this->message->success("Aluno e responsável atualizados com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Delete student (AJAX) - usually soft delete if model has deleted_at
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Filtra apenas alunos da escola do gestor logado
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id", "id={$id}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            echo json_encode(["success" => false, "message" => "Aluno não encontrado"]);
            return;
        }

        if (!$student->destroy()) { // base Model should soft-delete when "deleted_at" exists
            echo json_encode(["success" => false, "message" => "Falha ao excluir aluno"]);
            return;
        }

        $this->message->success("Aluno excluído com sucesso")->flash();
        echo json_encode(["success" => true]);
    }

    /**
     * Update student classroom
     * @param array $data
     */
    public function classroom(array $data): void
    {
        // Sanitiza entradas
        $studentId = filter_var($data["student_id"] ?? null, FILTER_VALIDATE_INT);
        $classroomId = filter_var($data["classroom_id"] ?? null, FILTER_VALIDATE_INT);

        if (!$studentId || !$classroomId) {
            echo json_encode([
                "success" => false,
                "message" => "Dados inválidos"
            ]);
            return;
        }

        // Busca aluno (apenas da escola do gestor logado)
        $student = (new ModelStudent())
            ->find("id = :id AND school_id = :school_id", "id={$studentId}&school_id={$this->school->id}")
            ->fetch();

        if (!$student) {
            echo json_encode([
                "success" => false,
                "message" => "Aluno não encontrado"
            ]);
            return;
        }

        // Atualiza turma
        $student->classroom_id = $classroomId;

        if (!$student->save()) {
            echo json_encode([
                "success" => false,
                "message" => $student->message()->getText() ?? "Erro ao salvar"
            ]);
            return;
        }

        echo json_encode([
            "success" => true,
            "message" => "Turma do aluno atualizada com sucesso"
        ]);
    }

    /**
     * Envia e-mail de boas-vindas para o responsável
     */
    private function sendWelcomeEmailGuardian(ModelUser $guardianUser, string $password, string $studentName): void
    {
        // Define o nome legível do perfil
        $roleName = 'Responsável';
        $loginUrl = url('/app/login');

        // Prepara o e-mail
        $view = new \League\Plates\Engine(__DIR__ . "/../../../shared/views/email", "php");

        $emailBody = $view->render("welcome-guardian", [
            "first_name" => explode(" ", $guardianUser->name)[0],
            "guardian_name" => $guardianUser->name,
            "student_name" => $studentName,
            "role_name" => $roleName,
            "email" => $guardianUser->email,
            "password" => $password,
            "login_url" => $loginUrl,
            "school_name" => $this->school->name
        ]);

        // Envia o e-mail
        $email = new Email();
        $email->bootstrap(
            "Bem-vindo ao " . CONF_SITE_NAME . " - Acesso de Responsável",
            $emailBody,
            $guardianUser->email,
            $guardianUser->name
        )->send();
    }
}

