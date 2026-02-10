<?php

namespace Source\Controllers\Company;

use Source\Core\Cookie;
use Source\Support\Email;
use Source\Models\System\User\ModelUser;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\Teacher\ModelTeacher;

/**
 * Controlador de Professores (Company)
 *
 * Gestores podem cadastrar professores vinculados à sua escola
 */
class Teachers extends Company
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Lista de professores da escola
     */
    public function list(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca apenas professores da escola do gestor logado
        $teachers = (new ModelTeacher())->findBySchool($this->school->id);

        $teachers_data = [];
        if (!empty($teachers)) {
            foreach ($teachers as $teacher) {
                $teacher_data = $teacher->data();
                $teachers_data[] = $teacher_data;
            }
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Professores",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $this->user;
        $params["teachers"] = $teachers_data;
        $params["page"] = "teachers";
        $params["app"] = "teachers/list";
        $params["message"] = flash();

        echo $this->view->render("teachers", $params);
    }

    /**
     * Carrega dados de um professor (edição)
     */
    public function load(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $teacher_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Busca apenas professores da escola do gestor logado
        $teacher = (new ModelTeacher())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$teacher_id}&school_id={$this->school->id}")
            ->fetch();

        if (!$teacher) {
            echo json_encode(["success" => false, "message" => "Professor inválido"]);
            return;
        }

        $teacher_data = $teacher->data();
        $teacher_data->updated_at = date_fmt_br($teacher_data->updated_at);

        unset(
            $teacher_data->created_at,
            $teacher_data->deleted_at
        );

        echo json_encode(["success" => true, "teacher" => $teacher_data]);
    }

    /**
     * Criação de professor
     */
    public function create(array $data): void
    {
        $password_hash = $data["password_hash"] ?? null;
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        $data["password_hash"] = $password_hash;

        if (!parent::csrfValidate($data)) {
            echo json_encode(["success" => false, "message" => "CSRF inválido"]);
            return;
        }

        // Validar dados do professor
        $validation = ModelTeacher::validateData($data, "insert");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        // Verifica se o usuário já existe pelo e-mail
        $userModel = new ModelUser();
        $existingUser = $userModel->findByEmail($data["email"]);

        if ($existingUser) {
            // Verifica se já é professor nesta escola
            $existingTeacher = (new ModelTeacher())
                ->find("user_id = :user_id AND school_id = :school_id AND deleted_at IS NULL", "user_id={$existingUser->id}&school_id={$this->school->id}")
                ->fetch();

            if ($existingTeacher) {
                echo json_encode(["success" => false, "message" => "Este professor já está cadastrado nesta escola."]);
                return;
            }

            // Usuário existe mas não é professor nesta escola
            // Atualizar o role para professor se necessário
            $teacherUser = $existingUser;
            if ($teacherUser->role !== ModelUser::$ROLE_PROFESSOR) {
                $teacherUser->role = ModelUser::$ROLE_PROFESSOR;
                if (!$teacherUser->save()) {
                    echo json_encode(["success" => false, "message" => "Falha ao atualizar perfil do usuário para professor."]);
                    return;
                }
            }

            // Vincular à escola via school_users se ainda não estiver vinculado
            $existingSchoolUser = (new ModelSchoolUser())
                ->find("user_id = :user_id AND school_id = :school_id", "user_id={$teacherUser->id}&school_id={$this->school->id}")
                ->fetch();

            if (!$existingSchoolUser) {
                $schoolUser = (new ModelSchoolUser())->bootstrap(
                    $teacherUser->id,
                    $this->school->id
                );

                if (!$schoolUser->save()) {
                    echo json_encode(["success" => false, "message" => "Falha ao vincular professor à escola."]);
                    return;
                }
            }
        } else {
            // Criar novo usuário com role professor
            $tmpPassword = $password_hash ?? generatePasswordModel();

            $teacherUser = $userModel->bootstrap(
                $data["name"],
                ModelUser::$ROLE_PROFESSOR,
                $data["email"],
                $tmpPassword
            );

            if (!$teacherUser->save()) {
                echo json_encode(["success" => false, "message" => $teacherUser->message()->getText()]);
                return;
            }

            // Vincular à escola via school_users
            $schoolUser = (new ModelSchoolUser())->bootstrap(
                $teacherUser->id,
                $this->school->id
            );

            if (!$schoolUser->save()) {
                // Rollback: remover usuário criado
                $teacherUser->destroy();
                echo json_encode(["success" => false, "message" => "Falha ao vincular professor à escola."]);
                return;
            }

            // Enviar e-mail de boas-vindas
            $this->sendWelcomeEmail($teacherUser, $tmpPassword);
        }

        // Criar registro de teacher
        $teacher = (new ModelTeacher())->bootstrap(
            $teacherUser->id,
            $this->school->id,
            $data["name"],
            $data["email"],
            $data["phone"] ?? null,
            $data["specialization"] ?? null,
            $data["bio"] ?? null
        );

        if (!$teacher || !$teacher->save()) {
            // Se criou usuário novo, fazer rollback
            if (isset($tmpPassword)) {
                $teacherUser->destroy();
                (new ModelSchoolUser())
                    ->find("user_id = :uid AND school_id = :sid", "uid={$teacherUser->id}&sid={$this->school->id}")
                    ->fetch()
                    ?->destroy();
            }
            echo json_encode(["success" => false, "message" => $teacher?->message()->getText() ?? "Falha ao criar professor"]);
            return;
        }

        $this->message->success("Professor criado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Professor criado com sucesso."]);
    }

    /**
     * Atualização de professor
     */
    public function edit(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!parent::csrfValidate($data)) {
            echo json_encode(["success" => false, "message" => "CSRF inválido"]);
            return;
        }

        $teacher_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Busca apenas professores da escola do gestor logado
        $teacher = (new ModelTeacher())
            ->find("id = :id AND school_id = :school_id AND deleted_at IS NULL", "id={$teacher_id}&school_id={$this->school->id}")
            ->fetch();

        if (!$teacher) {
            echo json_encode(["success" => false, "message" => "Professor não encontrado"]);
            return;
        }

        $validation = ModelTeacher::validateData($data, "update");
        if ($validation) {
            echo json_encode(["success" => false, "message" => $validation]);
            return;
        }

        // Atualizar dados do teacher
        $teacher->name = $data["name"];
        $teacher->email = $data["email"];
        $teacher->phone = $data["phone"] ?? null;
        $teacher->specialization = $data["specialization"] ?? null;
        $teacher->bio = $data["bio"] ?? null;

        if (!$teacher->save()) {
            echo json_encode(["success" => false, "message" => $teacher->message()->getText()]);
            return;
        }

        // Atualizar dados do usuário também
        $user = (new ModelUser())->findById($teacher->user_id);
        if ($user) {
            $user->name = $data["name"];
            $user->email = $data["email"];
            $user->save(); // Ignora falhas aqui pois o principal (teacher) já foi salvo
        }

        $this->message->success("Professor atualizado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Professor atualizado com sucesso."]);
    }

    /**
     * Exclusão de professor
     */
    public function delete(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        $teacher_id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        // Busca apenas professores da escola do gestor logado
        $teacher = (new ModelTeacher())
            ->find("id = :id AND school_id = :school_id", "id={$teacher_id}&school_id={$this->school->id}")
            ->fetch();

        if (!$teacher) {
            echo json_encode(["success" => false, "message" => "Professor não encontrado"]);
            return;
        }

        // Busca o usuário vinculado ao professor
        $user = (new ModelUser())->findById($teacher->user_id);

        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuário do professor não encontrado"]);
            return;
        }

        // Apaga o usuário (o professor será deletado por CASCADE)
        if (!$user->destroy()) {
            echo json_encode(["success" => false, "message" => "Falha ao excluir professor"]);
            return;
        }

        $this->message->success("Professor excluído com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Professor excluído com sucesso."]);
    }

    /**
     * Envia e-mail de boas-vindas para o professor
     */
    private function sendWelcomeEmail(ModelUser $teacherUser, string $password): void
    {
        $roleName = 'Professor';
        $loginUrl = url('/painel/login'); // Professores também acessam via painel da escola

        // Prepara o e-mail
        $view = new \League\Plates\Engine(__DIR__ . "/../../../shared/views/email", "php");

        $emailBody = $view->render("welcome-teacher", [
            "first_name" => explode(" ", $teacherUser->name)[0],
            "teacher_name" => $teacherUser->name,
            "role_name" => $roleName,
            "email" => $teacherUser->email,
            "password" => $password,
            "login_url" => $loginUrl,
            "school_name" => $this->school->name
        ]);

        // Envia o e-mail
        $email = new Email();
        $email->bootstrap(
            "Bem-vindo ao " . CONF_SITE_NAME . " - Acesso de Professor",
            $emailBody,
            $teacherUser->email,
            $teacherUser->name
        )->send();
    }

    /**
     * Gerador de senha (utilizado no modal)
     */
    public function gereratePassword(): void
    {
        echo json_encode(["password" => generatePasswordModel()]);
    }
}
