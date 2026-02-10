<?php

namespace Source\Controllers\Admin;

use Monolog\Handler\IFTTTHandler;
use Source\Core\Cookie;
use Source\Models\System\User\ModelUser;
use Source\Models\System\School\ModelSchool;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Support\Email;

/**
 * Controlador de Usuários (Admin)
 *
 * Vínculo 1:1 entre usuário e escola via users.school_id.
 * - Escola obrigatória apenas para perfis "gestor_escola" e "responsavel".
 * - Evita N+1 na listagem usando mapa de escolas.
 * - Em edição, preserva school_id quando o campo não for enviado e o perfil não exigir.
 */
class Users extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de usuários (tabela DataTables)
     * Anexa o nome da escola (única) em $user->school_names.
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca usuários
        $users = (new ModelUser())
            ->find()
            ->order("created_at DESC")
            ->fetch(true);

        // Busca escolas para o select e para montar mapa id=>nome (evita N+1)
        $schools = (new ModelSchool())->find()->fetch(true);
        $schoolMap = [];
        if ($schools) {
            foreach ($schools as $s) {
                $schoolMap[(int)$s->id] = $s->name;
            }
        }

        // Anexa nome da escola sem novas consultas
        $usersMap = [];
        if ($users) {
            foreach ($users as $user) {
                $userData = $user->data();
                $school_user = (new ModelSchoolUser())->find("user_id = :id", "id={$user->id}")->fetch();
                $userData->school_name = "";
                if(!empty($school_user)) {
                    $userData->school_name = (new ModelSchool())->findById($school_user->school_id)->name;
                }

                $usersMap[] = $userData;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Usuários",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["users"] = $usersMap;
        $params["schools"] = $schools ?? [];
        $params["page"] = "users";
        $params["app"] = "users/list";
        $params["message"] = flash();

        echo $this->view->render("users", $params);
    }

    /**
     * Carrega dados de um usuário (edição).
     * Retorna school_id (único) e dados do aluno se perfil = responsavel.
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $user_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $user = (new ModelUser())->findById($user_id);

        if (!$user) {
            echo json_encode(["sucess" => false, "message" => "Usuário inválido"]);
            return;
        }

        $user_data = $user->data();
        $user_data->updated_at = date_fmt_br($user_data->updated_at);

        $user_data->school_id = null;
        $school_user = (new ModelSchoolUser())->find("user_id = :id", "id={$user->id}")->fetch();
        if($school_user) {
            $user_data->school_id = $school_user->school_id;
        }

        // Se for responsável, carregar dados do aluno vinculado
        if ($user->role === ModelUser::$ROLE_RESPONSAVEL) {
            $guardian = (new ModelGuardian())->find("user_id = :user_id", "user_id={$user->id}")->fetch();

            if ($guardian && $guardian->student_id) {
                $student = (new ModelStudent())->findById($guardian->student_id);

                if ($student) {
                    $user_data->student = (object)[
                        'id' => $student->id,
                        'name' => $student->name,
                        'classroom_id' => $student->classroom_id
                    ];
                }
            }
        }

        unset(
            $user_data->password_hash,
            $user_data->two_factor_enabled,
            $user_data->created_at
        );

        echo json_encode(["success" => true, "user" => $user_data]);
    }

    /**
     * Criação de usuário (vínculo 1:1)
     * Quando perfil = responsavel, também cria o aluno vinculado
     */
    public function create(array $data): void
    {
        // 1. Segurança e Sanitização
        $password_hash = $data["password_hash"] ?? null;
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        $data["password_hash"] = $password_hash;

        if (!parent::csrfValidate($data)) {
            echo json_encode(["sucess" => false, "message" => "CSRF inválido"]);
            return;
        }

        // 2. Normalização de Campos Opcionais (não aplicável aqui)

        // 3. Validação de Dados
        $validation = ModelUser::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["sucess" => false, "message" => $validation]);
            return;
        }

        // 4. Validação de Regras de Negócio
        // Extrai school_id do payload
        $schoolId = $data["school_id"] ?? null;

        // Regra de obrigatoriedade
        if ($this->requiresSchool($data["role"] ?? null) && empty($schoolId)) {
            echo json_encode(["sucess" => false, "message" => "Selecione uma escola para este perfil."]);
            return;
        }

        // Valida escola se informada
        if (!empty($schoolId) && !$this->schoolExists($schoolId)) {
            echo json_encode(["sucess" => false, "message" => "A escola informada é inválida."]);
            return;
        }

        // 5. Upload de Arquivos (não aplicável no usuário base)

        // 6. Criar Entidade Principal (Usuário)
        $user = (new ModelUser())->bootstrap(
            $data["name"],
            $data["role"],
            $data["email"],
            $password_hash
        );

        if (!$user->save()) {
            echo json_encode(["sucess" => false, "message" => $user->message()->getText()]);
            return;
        }

        // Vincular usuário à escola
        if($user->role != ModelUser::$ROLE_ADMIN) {
            $school_user = (new ModelSchoolUser())->bootstrap($user->id, $schoolId);
            if(!$school_user->save()) {
                // ROLLBACK: Remove usuário criado
                $user->destroy();
                echo json_encode(["success" => false, "message" => $school_user->message()->getText()]);
                return;
            }
        }

        // 7-9. Se perfil for RESPONSÁVEL, criar aluno vinculado
        if ($data["role"] === ModelUser::$ROLE_RESPONSAVEL) {
            $studentCreated = $this->createStudentForGuardian($user, $data, $schoolId);

            if ($studentCreated !== true) {
                // ROLLBACK: Remove usuário e vínculo escola
                $user->destroy();
                echo json_encode(["success" => false, "message" => $studentCreated]);
                return;
            }
        }

        // Envia e-mail de boas-vindas
        $this->sendWelcomeEmail($user, $password_hash, $data["role"]);

        // 10. Retorno de Sucesso
        $this->message->success("Usuário criado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Usuário criado com sucesso."]);
    }

    /**
     * Atualização de usuário (vínculo 1:1)
     * Quando perfil = responsavel, também atualiza o aluno vinculado
     */
    public function edit(array $data): void
    {
        $password_hash = $data["password_hash"] ?? null;
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        $data["password_hash"] = $password_hash;

        if (!parent::csrfValidate($data)) {
            echo json_encode(["sucess" => false, "message" => "CSRF inválido"]);
            return;
        }

        $user_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $user = (new ModelUser())->findById($user_id);

        if (!$user) {
            echo json_encode(["sucess" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        $validation = ModelUser::validateData($data, "update");
        if ($validation) {
            echo json_encode(["sucess" => false, "message" => $validation]);
            return;
        }

        // Extrai school_id do payload
        $schoolId = $data["school_id"] ?? null;

        // Regra de obrigatoriedade
        if ($this->requiresSchool($data["role"] ?? null) && empty($schoolId)) {
            echo json_encode(["sucess" => false, "message" => "Selecione uma escola para este perfil."]);
            return;
        }

        // Valida escola se informada
        if (!empty($schoolId) && !$this->schoolExists($schoolId)) {
            echo json_encode(["sucess" => false, "message" => "A escola informada é inválida."]);
            return;
        }

        // Atualiza dados do usuário
        $user->name = $data["name"];
        $user->email = $data["email"];
        $user->role = $data["role"];
        if (!empty($data["password"])) {
            $user->setPassword($data["password"]);
        }
        $user->two_factor_enabled = !empty($data["two_factor_enabled"]) ? 1 : 0;

        if (!$user->save()) {
            echo json_encode(["sucess" => false, "message" => $user->message()->getText()]);
            return;
        }

        $school_user = (new ModelSchoolUser())->find("user_id = :id", "id={$user->id}")->fetch();
        if(!$school_user) {
            $school_user = (new ModelSchoolUser())->bootstrap($user->id, $schoolId);
        }

        $school_user->school_id = $schoolId;
        if(!$school_user->save()) {
            echo json_encode(["success" => false, "message" => $school_user->message()->getText()]);
            return;
        }

        // Se perfil for RESPONSÁVEL, atualizar aluno vinculado
        if ($data["role"] === ModelUser::$ROLE_RESPONSAVEL) {
            $studentUpdated = $this->updateStudentForGuardian($user, $data, $schoolId);

            if ($studentUpdated !== true) {
                echo json_encode(["success" => false, "message" => $studentUpdated]);
                return;
            }
        }

        $this->message->success("Usuário atualizado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Usuário atualizado com sucesso."]);
    }

    /**
     * Exclusão de usuário
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $user_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
        $user = (new ModelUser())->findById($user_id);

        if (!$user) {
            echo json_encode(["sucess" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        if (!$user->destroy()) {
            echo json_encode(["sucess" => false, "message" => "Falha ao excluir usuário"]);
            return;
        }

        $this->message->success("Usuário excluído com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Usuário excluído com sucesso."]);
    }

    /**
     * Gerador de senha (utilizado no modal)
     */
    public function gereratePassword(): void
    {
        echo json_encode(["password" => generatePasswordModel()]);
    }

    /**
     * Carrega turmas de uma escola específica (AJAX)
     * Usado no formulário de usuário responsável
     */
    public function loadClassrooms(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $schoolId = filter_var($data["school_id"] ?? null, FILTER_VALIDATE_INT);

        if (!$schoolId) {
            echo json_encode(["success" => false, "message" => "ID da escola inválido", "classrooms" => []]);
            return;
        }

        // Valida se a escola existe
        $school = (new ModelSchool())->findById($schoolId);
        if (!$school) {
            echo json_encode(["success" => false, "message" => "Escola não encontrada", "classrooms" => []]);
            return;
        }

        // Busca turmas da escola específica
        $classrooms = (new ModelClassroom())
            ->find("school_id = :school_id AND deleted_at IS NULL", "school_id={$schoolId}")
            ->order("name ASC")
            ->fetch(true);

        $classroomsData = [];
        if ($classrooms) {
            foreach ($classrooms as $classroom) {
                $classroomsData[] = [
                    'id' => $classroom->id,
                    'name' => $classroom->name
                ];
            }
        }

        echo json_encode([
            "success" => true,
            "classrooms" => $classroomsData
        ]);
    }

    // =======================
    // Métodos auxiliares 1:1
    // =======================

    /**
     * Cria aluno vinculado ao responsável (usado na criação de usuário responsável)
     * Segue o framework de criação do Students.php
     *
     * @param ModelUser $guardianUser Usuário responsável já criado
     * @param array $data Dados do formulário
     * @param int $schoolId ID da escola
     * @return bool|string Retorna true em sucesso ou mensagem de erro
     */
    private function createStudentForGuardian(ModelUser $guardianUser, array $data, int $schoolId): bool|string
    {
        // 7. Validar Dados Relacionados (Aluno)
        $studentArr = $data["student"] ?? null;
        if (empty($studentArr) || !is_array($studentArr)) {
            return "Dados do aluno ausentes.";
        }

        $sName = trim((string)($studentArr["name"] ?? ""));
        $sClassroomId = filter_var($studentArr["classroom_id"] ?? null, FILTER_VALIDATE_INT);

        // Validações mínimas
        if ($sName === "" || !$sClassroomId) {
            return "Nome do aluno ou turma inválidos.";
        }

        // Validar se a turma existe
        $classroom = (new ModelClassroom())->findById($sClassroomId);
        if (!$classroom || $classroom->deleted_at) {
            return "Turma inválida.";
        }

        // 8. Criar Entidade Relacionada (Aluno)
        $student = (new ModelStudent())->bootstrap(
            $schoolId,
            $sName,
            $sClassroomId,
            null // avatar opcional
        );

        if (!$student || !$student->save()) {
            return $student && $student->message()
                ? $student->message()->getText()
                : "Falha ao criar aluno";
        }

        // 9. Criar Vínculo Entre Entidades (Guardian)
        $guardian = (new ModelGuardian())->bootstrap(
            (int)$guardianUser->id,
            (int)$student->id,
            $guardianUser->name,
            $guardianUser->email,
            null // whatsapp opcional
        );

        if (!$guardian || !$guardian->save()) {
            // ROLLBACK: Remove aluno criado
            $student->destroy();

            return $guardian && $guardian->message()
                ? $guardian->message()->getText()
                : "Falha ao vincular aluno ao responsável";
        }

        return true;
    }

    /**
     * Atualiza aluno vinculado ao responsável (usado na edição de usuário responsável)
     *
     * @param ModelUser $guardianUser Usuário responsável
     * @param array $data Dados do formulário
     * @param int $schoolId ID da escola
     * @return bool|string Retorna true em sucesso ou mensagem de erro
     */
    private function updateStudentForGuardian(ModelUser $guardianUser, array $data, int $schoolId): bool|string
    {
        // Buscar o aluno vinculado ao responsável
        $guardian = (new ModelGuardian())->find(
            "user_id = :user_id",
            "user_id={$guardianUser->id}"
        )->fetch();

        if (!$guardian) {
            // Se não existe guardian, criar um novo
            return $this->createStudentForGuardian($guardianUser, $data, $schoolId);
        }

        // Validar dados do aluno
        $studentArr = $data["student"] ?? null;
        if (empty($studentArr) || !is_array($studentArr)) {
            return "Dados do aluno ausentes.";
        }

        $sName = trim((string)($studentArr["name"] ?? ""));
        $sClassroomId = filter_var($studentArr["classroom_id"] ?? null, FILTER_VALIDATE_INT);

        if ($sName === "" || !$sClassroomId) {
            return "Nome do aluno ou turma inválidos.";
        }

        // Atualizar dados do aluno
        $student = (new ModelStudent())->findById($guardian->student_id);
        if (!$student) {
            return "Aluno não encontrado.";
        }

        $student->name = $sName;
        $student->classroom_id = $sClassroomId;

        if (!$student->save()) {
            return $student->message()->getText() ?? "Falha ao atualizar aluno";
        }

        // Atualizar dados do guardian (sincronizar com usuário)
        $guardian->name = $guardianUser->name;
        $guardian->email = $guardianUser->email;

        if (!$guardian->save()) {
            return $guardian->message()->getText() ?? "Falha ao atualizar vínculo";
        }

        return true;
    }

    /**
     * Verifica se o perfil exige escola obrigatória.
     * Perfis obrigatórios: gestor_escola, responsavel e professor.
     */
    private function requiresSchool(?string $role): bool
    {
        return in_array($role, ["gestor_escola", "responsavel", "professor"], true);
    }

    /**
     * Verifica se a escola existe.
     */
    private function schoolExists(int $schoolId): bool
    {
        return (bool)(new ModelSchool())->findById($schoolId);
    }

    /**
     * Envia e-mail de boas-vindas para o novo usuário
     */
    private function sendWelcomeEmail(ModelUser $user, string $password, string $role): void
    {
        // Define a URL de login baseada no role
        $loginUrl = $this->getLoginUrlByRole($role);

        // Define o nome legível do perfil
        $roleNames = [
            'admin' => 'Administrador do Sistema',
            'gestor_escola' => 'Gestor da Escola',
            'responsavel' => 'Responsável',
            'estudante' => 'Estudante',
            'professor' => 'Professor'
        ];
        $roleName = $roleNames[$role] ?? 'Usuário';

        // Prepara o e-mail
        $view = new \League\Plates\Engine(__DIR__ . "/../../../shared/views/email", "php");

        $emailBody = $view->render("welcome", [
            "first_name" => explode(" ", $user->name)[0],
            "role_name" => $roleName,
            "email" => $user->email,
            "password" => $password,
            "login_url" => $loginUrl
        ]);

        // Envia o e-mail
        $email = new Email();
        $email->bootstrap(
            "Bem-vindo ao " . CONF_SITE_NAME,
            $emailBody,
            $user->email,
            $user->name
        )->send();
    }

    /**
     * Retorna a URL de login baseada no role do usuário
     */
    private function getLoginUrlByRole(string $role): string
    {
        $urls = [
            'admin' => url('/admin/login'),
            'gestor_escola' => url('/painel/login'),
            'professor' => url('/painel/login'),
            'responsavel' => url('/app/login'),
            'estudante' => url('/app/login')
        ];

        return $urls[$role] ?? url('/app/login');
    }
}

