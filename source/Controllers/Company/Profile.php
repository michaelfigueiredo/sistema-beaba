<?php

namespace Source\Controllers\Company;

use Source\Core\Cookie;

/**
 * Controlador de Perfil do Administrador da Escola
 */
class Profile extends Company
{
    /**
     * Tela de perfil do administrador
     */
    public function index(): void
    {
        $params = [];
        $params["head"] = $this->seo->render(
            "Perfil do Administrador",
            CONF_SITE_DESC,
            url("/painel/perfil"),
            theme("/assets/images/share.jpg", CONF_VIEW_APP)
        );

        // Dados do usuário logado
        $params["user"] = $this->user;

        // Dados da escola
        $params["school"] = $this->school;

        // Mensagens flash
        $params["message"] = flash();

        // Renderiza view
        echo $this->view->render("profile", $params);
    }

    /**
     * Atualizar perfil do usuário
     */
    public function update(): void
    {
        $this->csrfValidate();

        $data = filter_var_array($this->request->post(), FILTER_SANITIZE_SPECIAL_CHARS);

        if (empty($data["name"]) || empty($data["email"])) {
            $this->message->error("Nome e email são obrigatórios");
            $this->request->redirect(url("/painel/perfil"));
            return;
        }

        try {
            $this->user->data = [
                "name" => $data["name"],
                "email" => $data["email"]
            ];

            if (!empty($data["password"])) {
                if (strlen($data["password"]) < 8) {
                    $this->message->error("Senha deve ter no mínimo 8 caracteres");
                    $this->request->redirect(url("/painel/perfil"));
                    return;
                }
                $this->user->data["password_hash"] = password_hash($data["password"], PASSWORD_DEFAULT);
            }

            $this->user->save();

            $this->message->success("Perfil atualizado com sucesso!");
            $this->request->redirect(url("/painel/perfil"));
        } catch (\Exception $e) {
            $this->message->error("Erro ao atualizar perfil: " . $e->getMessage());
            $this->request->redirect(url("/painel/perfil"));
        }
    }
}
