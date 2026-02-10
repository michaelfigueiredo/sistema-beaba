<?php

namespace Source\Controllers\Admin;

use Source\Core\Cookie;
use Source\Models\System\User\ModelUser;
use Source\Support\Email;
use Source\Support\Upload;

/**
 * Controlador de Perfil (Admin)
 *
 * Permite ao usuário logado alterar:
 * - Nome
 * - Senha (com envio de e-mail de confirmação)
 * - Imagem de perfil
 */
class Profile extends Admin
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Exibe a página de perfil do usuário logado
     */
    public function index(?array $data): void
    {
        $data = filter_var_array($data ?? [], FILTER_SANITIZE_SPECIAL_CHARS);

        // Busca os dados atualizados do usuário logado
        $user = (new ModelUser())->findById($this->user->id);

        if (!$user) {
            $this->message->error("Usuário não encontrado")->flash();
            redirect("/admin");
            return;
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Meu Perfil",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["lgpd"] = Cookie::has($this->lgpd_key);
        $params["template"] = $this->template;
        $params["permissions"] = $this->permission;
        $params["user"] = $user;
        $params["page"] = "profile";
        $params["app"] = "profile";
        $params["message"] = flash();

        echo $this->view->render("profile", $params);
    }

    /**
     * Atualiza o nome do usuário
     */
    public function updateName(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // if (!parent::csrfValidate($data)) {
        //     echo json_encode(["success" => false, "message" => "CSRF inválido"]);
        //     return;
        // }

        $name = trim($data["name"] ?? "");

        if (empty($name)) {
            echo json_encode(["success" => false, "message" => "O nome não pode estar vazio"]);
            return;
        }

        // Busca o usuário logado
        $user = (new ModelUser())->findById($this->user->id);

        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        // Atualiza o nome
        $user->name = $name;

        if (!$user->save()) {
            echo json_encode(["success" => false, "message" => $user->message()->getText()]);
            return;
        }

        $this->message->success("Nome atualizado com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Nome atualizado com sucesso"]);
    }

    /**
     * Atualiza a senha do usuário e envia e-mail de confirmação
     */
    public function updatePassword(array $data): void
    {
        $password_current = $data["password_current"] ?? null;
        $password_new = $data["password_new"] ?? null;
        $password_confirm = $data["password_confirm"] ?? null;

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);
        $data["password_current"] = $password_current;
        $data["password_new"] = $password_new;
        $data["password_confirm"] = $password_confirm;

        if (!parent::csrfValidate($data)) {
            echo json_encode(["success" => false, "message" => "CSRF inválido"]);
            return;
        }

        // Validações
        if (empty($data["password_current"]) || empty($data["password_new"]) || empty($data["password_confirm"])) {
            echo json_encode(["success" => false, "message" => "Todos os campos de senha são obrigatórios"]);
            return;
        }

        if ($data["password_new"] !== $data["password_confirm"]) {
            echo json_encode(["success" => false, "message" => "A nova senha e a confirmação não coincidem"]);
            return;
        }

        // Busca o usuário logado
        $user = (new ModelUser())->findById($this->user->id);

        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        // Verifica a senha atual
        if (!passwd_verify($data["password_current"], $user->password_hash)) {
            echo json_encode(["success" => false, "message" => "A senha atual está incorreta"]);
            return;
        }

        // Valida a nova senha
        if (!is_passwd($data["password_new"])) {
            $min = CONF_PASSWD_MIN_LEN;
            $max = CONF_PASSWD_MAX_LEN;
            echo json_encode(["success" => false, "message" => "A nova senha deve ter entre {$min} e {$max} caracteres"]);
            return;
        }

        // Atualiza a senha
        if (!$user->setPassword($data["password_new"])) {
            echo json_encode(["success" => false, "message" => $user->message()->getText()]);
            return;
        }

        if (!$user->save()) {
            echo json_encode(["success" => false, "message" => $user->message()->getText()]);
            return;
        }

        // Envia e-mail de confirmação com a nova senha
        $this->sendPasswordChangeEmail($user, $data["password_new"]);

        $this->message->success("Senha atualizada com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Senha atualizada com sucesso. Um e-mail de confirmação foi enviado."]);
    }

    /**
     * Atualiza a imagem de perfil do usuário
     */
    public function updatePhoto(array $data): void
    {
        // if (!parent::csrfValidate($data)) {
        //     echo json_encode(["success" => false, "message" => "CSRF inválido"]);
        //     return;
        // }

        // Busca o usuário logado
        $user = (new ModelUser())->findById($this->user->id);

        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        // Verifica se foi enviado um arquivo
        if (empty($_FILES["photo"]) || $_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
            echo json_encode(["success" => false, "message" => "Nenhuma imagem foi enviada ou ocorreu um erro no upload"]);
            return;
        }

        // Validar tipo MIME
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($_FILES['photo']['type'], $allowed)) {
            echo json_encode(["success" => false, "message" => "Formato de imagem inválido. Permitidos: JPG, PNG, GIF, WEBP"]);
            return;
        }

        // Validar tamanho (máximo 5MB)
        if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            echo json_encode(["success" => false, "message" => "Imagem muito grande (máx. 5MB)."]);
            return;
        }

        // Remover foto antiga se existir
        if (!empty($user->photo)) {
            $oldPhotoPath = CONF_UPLOAD_DIR . "/" . $user->photo;
            if (file_exists($oldPhotoPath)) {
                unlink($oldPhotoPath);
            }

            // Limpar miniaturas
            $thumb = new \Source\Support\Thumb();
            $thumb->flush($user->photo);
        }

        // Upload da nova imagem usando a classe Upload (padrão: images/2025/10/user-nome-id.jpg)
        $upload = new Upload();
        $photo_path = $upload->image(
            $_FILES['photo'],
            "user-" . str_slug($user->name) . "-" . uniqid(),
            500
        );

        if (!$photo_path) {
            echo json_encode(["success" => false, "message" => $upload->message()]);
            return;
        }

        // Atualiza o banco de dados
        $user->photo = $photo_path;

        if (!$user->save()) {
            echo json_encode(["success" => false, "message" => $user->message()->getText()]);
            return;
        }

        $photoUrl = url("/" . CONF_UPLOAD_DIR . "/" . $photo_path);

        $this->message->success("Foto de perfil atualizada com sucesso")->flash();
        echo json_encode([
            "success" => true,
            "message" => "Foto de perfil atualizada com sucesso",
            "photo_url" => $photoUrl
        ]);
    }

    /**
     * Remove a imagem de perfil do usuário
     */
    public function removePhoto(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // if (!parent::csrfValidate($data)) {
        //     echo json_encode(["success" => false, "message" => "CSRF inválido"]);
        //     return;
        // }

        // Busca o usuário logado
        $user = (new ModelUser())->findById($this->user->id);

        if (!$user) {
            echo json_encode(["success" => false, "message" => "Usuário não encontrado"]);
            return;
        }

        // Remove o arquivo físico se existir
        if (!empty($user->photo)) {
            $photoPath = CONF_UPLOAD_DIR . "/" . $user->photo;
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }

            // Limpar miniaturas
            $thumb = new \Source\Support\Thumb();
            $thumb->flush($user->photo);
        }

        // Remove do banco de dados
        $user->photo = null;

        if (!$user->save()) {
            echo json_encode(["success" => false, "message" => $user->message()->getText()]);
            return;
        }

        $this->message->success("Foto de perfil removida com sucesso")->flash();
        echo json_encode(["success" => true, "message" => "Foto de perfil removida com sucesso"]);
    }

    /**
     * Envia e-mail de confirmação de alteração de senha
     */
    private function sendPasswordChangeEmail(ModelUser $user, string $newPassword): void
    {
        // Define a URL de login baseada no role
        $loginUrl = $this->getLoginUrlByRole($user->role);

        // Define o nome legível do perfil
        $roleNames = [
            'admin' => 'Administrador do Sistema',
            'gestor_escola' => 'Gestor da Escola',
            'responsavel' => 'Responsável',
            'estudante' => 'Estudante',
            'professor' => 'Professor'
        ];
        $roleName = $roleNames[$user->role] ?? 'Usuário';

        // Prepara o e-mail
        $view = new \League\Plates\Engine(__DIR__ . "/../../../shared/views/email", "php");

        $emailBody = $view->render("password-changed", [
            "first_name" => explode(" ", $user->name)[0],
            "role_name" => $roleName,
            "email" => $user->email,
            "new_password" => $newPassword,
            "login_url" => $loginUrl,
            "change_date" => date("d/m/Y H:i")
        ]);

        // Envia o e-mail
        $email = new Email();
        $email->bootstrap(
            "Sua senha foi alterada - " . CONF_SITE_NAME,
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
