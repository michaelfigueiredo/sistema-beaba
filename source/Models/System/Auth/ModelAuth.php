<?php

namespace Source\Models\System\Auth;

use Source\Core\View;
use Source\Core\Model;
use Source\Core\Cookie;
use Source\Core\Session;
use Source\Support\Email;
use Source\Models\System\User\ModelUser;

use Source\Models\System\School\ModelSchool;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\School\ModelSchoolUser;
use Source\Models\System\Student\ModelStudent;

/**
 * ModelAuth class
 * @package Source\Models\Auth
 *
 * System Class
 */
class ModelAuth extends Model
{

    public static $AUTH_LOGIN = "auth_login";

    public static $AUTH_AREA_COLABORATOR = "colaborator";
    public static $AUTH_AREA_COMPANY = "company";
    public static $AUTH_AREA_CLIENT = "client";
    public static $AUTH_AREA_ADMIN = "admin";

    /** @var array $areas_list */
    private static array $areas_list = [
        "colaborator" => "colaborador",
        "company" => "empresa",
        "client" => "clientes",
        "admin" => "administrativo"
    ];

    private static array $areas_config = [
        "colaborador" => [
            "class" => "primary",
            "icon" => "user",
            "label" => "Colaborador"
        ],
        "empresa" => [
            "class" => "secondary",
            "icon" => "building",
            "label" => "Empresa"
        ],
        "clientes" => [
            "class" => "danger",
            "icon" => "users",
            "label" => "Cliente"
        ],
        "administrativo" => [
            "class" => "dark",
            "icon" => "users",
            "label" => "Administrativo"
        ]
    ];


    /**
     * construct function
     *
     * @param string $key Session key para isolamento por área (padrão: "auth_login" para App)
     *                     - "auth_login" para Alunos/Responsáveis (App)
     *                     - "auth_admin" para Administradores (Admin)
     *                     - "auth_company" para Gerentes de Escola (Company)
     */
    public function __construct(string $key = "auth_login")
    {

        self::$AUTH_LOGIN = $key;

        parent::__construct("users", ["id"], ["email", "password"]);
    }

    /**
     * register: Valida todas as regras de negócio e cadastra um novo usuário na base de dados
     *
     * @param ModelUser $user
     * @return boolean
     */
    public function register(ModelUser $user): bool
    {
        if (!$user->save()) {
            $this->message = $user->message();
            return false;
        }

        $view_confirm = new View(__DIR__ . "/../../../shared/views/email");
        $message = $view_confirm->render("confirm", [
            "first_name" => $user->first_name,
            "confirm_link" => url("/app/confirmado/" . base64_encode($user->email)),
        ]);

        (new Email())->bootstrap(
            "Ative sua conta - " . CONF_SITE_NAME,
            $message,
            $user->email,
            "{$user->first_name} {$user->last_name}"
        )->send();

        return true;
    }

    /**
     * login
     *
     * @param string $email
     * @param string $password
     * @param boolean $save_cookie (Serve para salvar os dados do usuário na memória)
     * @return boolean
     */
    public function login(string $email, string $password, bool $save_inputs = false): bool
    {
        if (!is_email($email)) {
            $this->message->warning("O e-mail não é válido");
            return false;
        }

        $cookie = new Cookie();
        if ($save_inputs) {
            $cookie->set("auth_email", $email);
        } else {
            $cookie->unset("auth_email", null);
        }

        if (!is_passwd($password)) {
            $this->message->warning("A senha informada não é válida, a senha deve conter entre 8 e 40 caracteres");
            return false;
        }

        $user = (new ModelUser())->findByEmail($email);
        if (!$user) {
            $this->message->error("O e-mail informado não está cadastrado");
            return false;
        }

        if (!passwd_verify($password, $user->password_hash)) {
            $this->message->error("E-mail ou senha não conferem");
            return false;
        }

        if (passwd_rehash($user->password_hash)) {
            $user->password_hash = $password;
            $user->save();
        }

        (new Session())->set(self::$AUTH_LOGIN, $user->id);
        return true;
    }

    /**
     * attempt function
     *
     * @param string $email
     * @param string $password
     * @param integer $level
     * @return ModelUser|null
     */
    public function attempt(string $email, string $password, int $level): ?ModelUser
    {

        if (!is_email($email)) {
            $this->message->warning("E-mail ou senha não conferem");
            return null;
        }

        if (!is_passwd($password)) {
            $this->message->warning("E-mail ou senha não conferem");
            return null;
        }

        $user = (new ModelUser())->findByEmail($email);
        if (!$user) {
            $this->message->error("E-mail ou senha não conferem");
            return null;
        }

        // if ($user->status == "registered") {
        //     $this->message->error("O e-mail não foi confirmado");
        //     return null;
        // }

        if (!passwd_verify($password, $user->password)) {
            $this->message->error("E-mail ou senha não conferem");
            return null;
        }

        if ($user->level < $level) {
            $this->message->error("Desculpe, mas você não tem permissão para logar-se aqui");
            return null;
        }

        if (passwd_rehash($user->password)) {
            $user->password = $password;
            $user->save();
        }

        return $user;
    }



    /**
     * logout2
     *
     * @return void
     */
    public static function logout2(): void
    {
        (new Session())->unset(self::$AUTH_LOGIN, null);
    }


    /**
     * user function
     *
     * @return ModelUser|null
     */
    public static function user(): ?ModelUser
    {
        $session = new Session();

        // Se não há usuário autenticado em sessão, retorna null
        if (!$session->has(self::$AUTH_LOGIN)) {
            return null;
        }

        // Busca o usuário pelo ID salvo na sessão
        $authVar = self::$AUTH_LOGIN;
        $user = (new ModelUser())->findById($session->$authVar);

        if (!$user) {
            return null;
        }

        // Carrega as escolas vinculadas (via tabela pivô) e injeta na instância
        $pivot = new ModelSchoolUser();
        $schools = $pivot->schoolsByUserId((int)$user->id, true, "id, name");

        // Anexa a lista de escolas e uma string com os nomes (separados por vírgula)
        if (!empty($schools)) {
            $names = array_map(static function ($s) {
                return $s->name ?? "";
            }, $schools);
            $names = array_filter($names);
            $user->school_names = !empty($names) ? implode(" / ", $names) : null;
        } else {
            $user->school_names = null;
        }

        return $user;
    }

    /**
     * company function
     *
     * @return ModelSchool|null
     */
    public static function school(): ?ModelSchool
    {
        $user = self::user();
        $user_company = (new ModelSchoolUser())->find("user_id = :user_id", "user_id={$user->id}")->fetch();

        return (new ModelSchool())->findById($user_company->school_id);
    }

    /**
     * guardian function
     *
     * @return ModelGuardian|null
     */
    public static function guardian(): ?ModelGuardian
    {
        $user = self::user();
        return (new ModelGuardian())->find("user_id = :user_id", "user_id={$user->id}")->fetch();
    }

    /**
     * student function
     *
     * @return ModelStudent|null
     */
    public static function student(): ?ModelStudent
    {
        $guardian = self::guardian();
        return (new ModelStudent())->find("id = :id", "id={$guardian->student_id}")->fetch();
    }

    /**
     * forget function
     *
     * @param string $email
     * @return boolean
     */
    public function forget(string $email): bool
    {
        $user = (new ModelUser())->findByEmail($email);
        if (!$user) {
            $this->message->warning("E-mail não cadastrado");
            return false;
        }

        $user->forget = md5(uniqid(rand(), true));
        $user->save();

        $view_confirm = new View(__DIR__ . "/../../../shared/views/email");
        $mail_base64 = base64_encode($user->email);
        $message = $view_confirm->render("forget", [
            "first_name" => $user->first_name,
            "forget_link" => url("/alterar-senha/{$mail_base64}|{$user->forget}"),
        ]);

        $email = (new Email())->bootstrap(
            "Recupere sua senha no " . CONF_SITE_NAME,
            $message,
            $user->email,
            "{$user->first_name} {$user->last_name}"
        )->send();

        if (!$email) {
            return false;
        }

        return true;
    }

    /**
     * getAreas function
     *
     * @return array
     */
    public static function getAreas(): array
    {
        return self::$areas_list;
    }

    /**
     * getAreasConfig function
     *
     * @return array
     */
    public static function getAreasConfig(): array
    {
        return self::$areas_config;
    }


    


    /**
     * reset function
     *
     * @param string $email
     * @param string $forget
     * @param string $password
     * @param string $password_re
     * @return boolean
     */
    public function reset(string $email, string $forget, string $password, string $password_re): bool
    {

        if (!is_email($email)) {
            $this->message->warning("O e-mail informado está incorreto");
            return false;
        }

        $user = (new ModelUser())->findByEmail($email);
        if (!$user) {
            $this->message->warning("Usuário não encontrado");
            return false;
        }

        if ($user->forget != $forget) {
            $this->message->warning("O código para alteração de senha é inválido");
            return false;
        }

        if (!is_passwd($password)) {
            $min = CONF_PASSWD_MIN_LEN;
            $max = CONF_PASSWD_MAX_LEN;
            $this->message->info("A sua senha deve ter entre {$min} e {$max} caracteres");
            return false;
        }

        if ($password != $password_re) {
            $this->message->warning("As senhas não conferem");
            return false;
        }


        $passwd = passwd($password);

        $user->password = $passwd;
        $user->forget = null;
        $user->save();
        return true;
    }
}
