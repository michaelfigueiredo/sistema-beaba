<?php

namespace Source\Controllers\Auth;

use Source\Core\Cookie;
use Source\Core\Controller;
use Source\Models\System\Auth\ModelAuth;
use Source\Models\System\TermsAccept\ModelTermsAccept;
use Source\Models\System\User\ModelUser;

/**
 * AuthCompany class
 * Responsável por controlar a autenticação da empresa
 */
class AuthCompany extends Controller
{

    /**
     * __construct function
     */
    public function __construct()
    {
        parent::__construct(__DIR__ . "/../../../themes/" . CONF_VIEW_AUTH . "/");
    }

    /**
     * login function
     *
     * @param array $data
     * @return void
     */
    public function login(array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!empty($data["csrf"])) {

            if (!csrf_verify($data)) {
                $json["message"] = $this->message->error("Erro ao enviar, favor usar o formulário")->render();
                echo json_encode($json);
                return;
            }


            // if (request_limit("authlogin", 3, (60 * 5))) {
            //     $json["message"] = $this->message->warning("Você já efetuou 3 tentativas e esse é o limite, por favor aguarde 5 minutos e tente novamente")->render();
            //     echo json_encode($json);
            //     return;
            // }

            if (empty($data["email"]) || empty($data["password"])) {
                $json["message"] = $this->message->warning("E-mail ou senha não informado")->render();
                echo json_encode($json);
                return;
            }
            

            $save_inputs = (!empty($data["save_inputs"]) ? true : false);
            $auth = new ModelAuth("auth_company");
            $login = $auth->login(trim($data["email"]), trim($data["password"]), $save_inputs);

            if($login) {
                $json["redirect"] = url("/painel");
            } else {
                $json["message"] = $this->message->warning("E-mail ou senha incorretos")->render();
            }

            echo json_encode($json);
            return;
        }

        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Login",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["user"] = $this->user;
        $params["template"] = $this->template;
        $params["lgpd"] = true;
        $params["page"] = "login";
        $params["app"] = "login/client";
        $params["message"] = flash();

        echo $this->view->render("widgets/company/login", $params);
    }

    /**
     * logout
     *
     * @return void
     */
    public function logout(): void
    {
        (new ModelAuth("auth_company"))->logout2();
        redirect("/painel/login");
    }

    /**
     * register
     *
     * @param array|null $data
     * @return void
     */
    public function register(?array $data): void
    {
    }

    /**
     * registerConfirm function
     *
     * @return void
     */
    public function registerConfirm(): void
    {
    }

    /**
     * registerConfirmed
     *
     * @param array|null $data
     * @return void
     */
    public function registerConfirmed(?array $data): void
    {
    }

    /**
     * forget
     *
     * @param array|null $data
     * @return void
     */
    public function forget(?array $data): void
    {
        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        if (!empty($data["csrf"])) {

            if (!csrf_verify($data)) {
                $json["message"] = $this->message->error("Erro ao enviar, favor usar o formulário")->render();
                echo json_encode($json);
                return;
            }

            if (empty($data["email"])) {
                $json["message"] = $this->message->warning("Informe seu e-mail para recuperação")->render();
                echo json_encode($json);
                return;
            }

            if (!is_email($data["email"])) {
                $json["message"] = $this->message->warning("O e-mail informado é inválido")->render();
                echo json_encode($json);
                return;
            }

            // Busca o usuário pelo email
            $user = new ModelUser();
            $userFound = $user->findByEmail($data["email"]);

            if (!$userFound) {
                $json["message"] = $this->message->error("E-mail não encontrado em nossa base de dados")->render();
                echo json_encode($json);
                return;
            }

            // Gera código de 6 dígitos
            $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            // Salva o código na sessão temporariamente
            $_SESSION["password_reset"] = [
                "email" => $data["email"],
                "code" => $code,
                "expires" => time() + (60 * 15) // 15 minutos
            ];

            // Prepara o email
            $view = new \League\Plates\Engine(__DIR__ . "/../../../shared/views/email", "php");

            $emailBody = $view->render("forget", [
                "first_name" => explode(" ", $userFound->name)[0],
                "forget_link" => url("/painel/reset?email=" . base64_encode($data["email"]) . "&code=" . $code)
            ]);

            // Envia o email
            $email = new \Source\Support\Email();
            $send = $email->bootstrap(
                "Recuperação de Senha - " . CONF_SITE_NAME,
                $emailBody,
                $data["email"],
                $userFound->name
            )->send();

            if ($send) {
                $json["message"] = $this->message->success("Enviamos um link de recuperação para seu e-mail!")->render();
            } else {
                $json["message"] = $this->message->error("Erro ao enviar e-mail. Tente novamente mais tarde.")->render();
            }

            echo json_encode($json);
            return;
        }

        // Exibe a tela de recuperação
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Recuperar Senha",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["message"] = flash();
        echo $this->view->render("widgets/company/forget", $params);
    }

    /**
     * reset
     *
     * @param array $data
     * @return void
     */
    public function reset(array $data): void
    {
        // Mescla os dados do array com os parâmetros GET (query string)
        if (!empty($_GET)) {
            $data = array_merge($data, $_GET);
        }

        $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // Se vier CSRF, é POST (processamento do formulário)
        if (!empty($data["csrf"])) {

            if (!csrf_verify($data)) {
                $json["message"] = $this->message->error("Erro ao enviar, favor usar o formulário")->render();
                echo json_encode($json);
                return;
            }

            if (empty($data["password"]) || empty($data["password_confirm"])) {
                $json["message"] = $this->message->warning("Preencha todos os campos de senha")->render();
                echo json_encode($json);
                return;
            }

            if ($data["password"] !== $data["password_confirm"]) {
                $json["message"] = $this->message->warning("As senhas não são iguais")->render();
                echo json_encode($json);
                return;
            }

            if (!is_passwd($data["password"])) {
                $min = CONF_PASSWD_MIN_LEN;
                $max = CONF_PASSWD_MAX_LEN;
                $json["message"] = $this->message->warning("A senha deve ter entre {$min} e {$max} caracteres")->render();
                echo json_encode($json);
                return;
            }

            // Decodifica o email do base64
            if (empty($data["email_encoded"])) {
                $json["message"] = $this->message->error("Link inválido")->render();
                echo json_encode($json);
                return;
            }

            $email = base64_decode($data["email_encoded"]);

            if (!is_email($email)) {
                $json["message"] = $this->message->error("Link de recuperação inválido")->render();
                echo json_encode($json);
                return;
            }

            // Verifica o código na sessão
            if (empty($_SESSION["password_reset"])) {
                $json["message"] = $this->message->error("Sessão de recuperação expirada. Solicite um novo link.")->render();
                echo json_encode($json);
                return;
            }

            $resetData = $_SESSION["password_reset"];

            // Verifica se o email confere
            if ($resetData["email"] !== $email) {
                $json["message"] = $this->message->error("Link de recuperação inválido")->render();
                echo json_encode($json);
                return;
            }

            // Verifica se o código confere
            if (empty($data["code"]) || $resetData["code"] !== $data["code"]) {
                $json["message"] = $this->message->error("Código de recuperação inválido")->render();
                echo json_encode($json);
                return;
            }

            // Verifica se não expirou (15 minutos)
            if (time() > $resetData["expires"]) {
                unset($_SESSION["password_reset"]);
                $json["message"] = $this->message->error("Link de recuperação expirado. Solicite um novo.")->render();
                echo json_encode($json);
                return;
            }

            // Busca o usuário e atualiza a senha
            $user = new ModelUser();
            $userFound = $user->findByEmail($email);

            if (!$userFound) {
                $json["message"] = $this->message->error("Usuário não encontrado")->render();
                echo json_encode($json);
                return;
            }

            // Define a nova senha
            if (!$userFound->setPassword($data["password"])) {
                $json["message"] = $userFound->message()->render();
                echo json_encode($json);
                return;
            }

            // Salva a senha
            if (!$userFound->save()) {
                $json["message"] = $userFound->message()->render();
                echo json_encode($json);
                return;
            }

            // Remove a sessão de reset
            unset($_SESSION["password_reset"]);

            $json["message"] = $this->message->success("Senha alterada com sucesso!")->render();
            $json["redirect"] = url("/painel/login");

            echo json_encode($json);
            return;
        }

        // GET - Exibe o formulário de reset
        // Valida parâmetros da URL
        if (empty($data["email"]) || empty($data["code"])) {
            flash("error", "Link de recuperação inválido");
            redirect("/painel/login");
            return;
        }

        $email = base64_decode($data["email"]);

        if (!is_email($email)) {
            flash("error", "Link de recuperação inválido");
            redirect("/painel/login");
            return;
        }

        // Verifica se o usuário existe
        $user = new ModelUser();
        $userFound = $user->findByEmail($email);

        if (!$userFound) {
            flash("error", "Link de recuperação inválido");
            redirect("/painel/login");
            return;
        }

        // Valida formato do código (6 dígitos)
        if (!preg_match('/^\d{6}$/', $data["code"])) {
            flash("error", "Link de recuperação inválido");
            redirect("/painel/login");
            return;
        }

        // Se não existe sessão, cria uma nova com os dados do link
        // Isso permite que o link funcione mesmo abrindo em outro navegador
        if (empty($_SESSION["password_reset"])) {
            $_SESSION["password_reset"] = [
                "email" => $email,
                "code" => $data["code"],
                "expires" => time() + (60 * 15) // 15 minutos a partir de agora
            ];
        }

        $resetData = $_SESSION["password_reset"];

        // Verifica se o email e código conferem
        if ($resetData["email"] !== $email || $resetData["code"] !== $data["code"]) {
            flash("error", "Link de recuperação inválido");
            redirect("/painel/login");
            return;
        }

        // Verifica se não expirou
        if (time() > $resetData["expires"]) {
            unset($_SESSION["password_reset"]);
            flash("error", "Link de recuperação expirado. Solicite um novo.");
            redirect("/painel/forget");
            return;
        }

        // Exibe a tela de reset
        $params = [];
        $params["head"] = $this->seo->render(
            CONF_SITE_NAME . " - Redefinir Senha",
            CONF_SITE_DESC,
            url(),
            theme("/assets/images/share.jpg", CONF_VIEW_APP),
        );

        $params["email_encoded"] = $data["email"];
        $params["code"] = $data["code"];
        $params["message"] = flash();
        echo $this->view->render("widgets/company/reset", $params);
    }
    /**
     * terms function
     *
     * @param array $data
     * @return void
     */
    public function terms(array $data): void
    {

        // $data = filter_var_array($data, FILTER_SANITIZE_SPECIAL_CHARS);

        // $cookie_terms = new ModelTermsAccept();

        // $user = ModelAuth::user();
        // if(empty($user)) {
        //     redirect("/app/login");
        //     exit();
        // }

        // if ($cookie_terms->verify($user)) {

        //     redirect("/app/campanhas");
        //     exit();
        
        // } else {
        //     if (!empty($data["action"])) {
        //         if ($data["action"] == "aceitar") {
        //             $cookie_terms->accepted($user->id, ModelTermsAccept::$TICKET_STATUS_ACCEPTED);
        //             redirect("/app/campanhas");
        //         } else {
        //             var_dump("Você precisa aceitar os termos antes de continuar");
        //         }
        //         exit();
        //     }
        // }

        // $params = [];
        // $params["template"] = $this->template;
        // $params["permissions"] = $this->permission;
        // $params["lgpd"] = Cookie::has(CONF_LGPD_KEY);
        // $params["head"] = $this->seo->render(
        //     CONF_SITE_NAME . " - Termos de uso",
        //     CONF_SITE_DESC,
        //     url("/termos"),
        //     theme("/assets/images/share.jpg"),
        // );

        // $params["message"] = flash();

        // echo $this->view->render("widgets/app/terms", $params);
    }

    /**
     * lgpd function
     *
     * @return void
     */
    public function lgpd(): void
    {
        $lgpd = new Cookie();
        if (!$lgpd::has(CONF_LGPD_KEY)) {
            $lgpd->set(CONF_LGPD_KEY, "true");
        } else {
            $lgpd->regenerate(CONF_LGPD_KEY, "true");
        }

        redirect("/");
    }
}
