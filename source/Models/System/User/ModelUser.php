<?php

namespace Source\Models\System\User;

use Source\Core\Model;

/**
 * Class ModelUser
 * Gerencia usuários do sistema (admin/gestor_escola/responsavel)
 *
 * Tabela: users
 * PK: id (BIGINT UNSIGNED AI)
 * UNIQUE: email
 */
class ModelUser extends Model
{
    /** ===== Domain: Roles ===== */
    public static string $ROLE_ADMIN         = 'admin';
    public static string $ROLE_GESTOR_ESCOLA = 'gestor_escola';
    public static string $ROLE_RESPONSAVEL   = 'responsavel';
    public static string $ROLE_PROFESSOR     = 'professor';

    /** @var array Lista de roles legíveis */
    private static array $roles_list = [];

    /**
     * Inicializador estático
     */
    public static function init(): void
    {
        if (empty(self::$roles_list)) {
            self::$roles_list = [
                self::$ROLE_ADMIN         => 'Administrador',
                self::$ROLE_GESTOR_ESCOLA => 'Gestor da Escola',
                self::$ROLE_RESPONSAVEL   => 'Responsável/Aluno',
                self::$ROLE_PROFESSOR     => 'Professor',
            ];
        }
    }

    /**
     * Construtor
     */
    public function __construct()
    {
        self::init(); // garante que roles_list foi inicializado

        parent::__construct(
            "users",
            ["id"],                                   // protegidos
            ["name","role","email"]                  // obrigatórios
        );
    }

    /**
     * Bootstrap para popular entidade com validações básicas
     */
    public function bootstrap(
        string $name,
        string $role,
        string $email,
        ?string $password_hash = null,
        bool $two_factor_enabled = false
    ): ?self {
        self::init();

        $role = trim($role);
        $email = str_to_lower(trim($email));


        $this->name = $name;
        $this->role = $role;
        $this->email = $email;
        $this->password_hash = passwd($password_hash);
        $this->two_factor_enabled = $two_factor_enabled ? "1" : "0";

        return $this;
    }

    /**
     * Validação completa de dados (para uso antes de save)
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        self::init();

        $errors = "";

        // role
        if (empty($data["role"]) || !array_key_exists($data["role"], self::$roles_list)) {
            $errors .= "Perfil de usuário inválido.<br>";
        }

        // email
        if (empty($data["email"]) || !is_email($data["email"])) {
            $errors .= "O e-mail informado é inválido.<br>";
        }

        if (!is_email($data["email"])) {
            $errors .= "O e-mail informado é inválido.<br>";
            return null;
        }

        // senha (apenas em insert ou quando enviada em update)
        if ($action === "insert" || (!empty($data["password_hash"]))) {
            $pwd = $data["password_hash"] ?? "";
            if (!is_passwd($pwd)) {
                $min = CONF_PASSWD_MIN_LEN;
                $max = CONF_PASSWD_MAX_LEN;
                $errors .= "A senha deve ter entre {$min} e {$max} caracteres.<br>";
            }
        }

        return $errors ?: null;
    }

    /**
     * Busca por e-mail
     */
    public function findByEmail(string $email, string $columns = "*"): ?self
    {
        $email = str_to_lower(trim($email));
        $find = $this->find("email = :email", "email={$email}", $columns);
        return $find->fetch();
    }

    /**
     * Ativa/Desativa 2FA e salva
     */
    public function setTwoFactor(bool $enabled): bool
    {
        if (empty($this->id)) {
            $this->message()->warning("Usuário inválido para atualizar 2FA.");
            return false;
        }
        $this->two_factor_enabled = $enabled ? 1 : 0;
        return $this->save();
    }

    /**
     * Atualiza o last_login_at para NOW()
     */
    public function touchLastLogin(): bool
    {
        if (empty($this->id)) {
            return false;
        }
        $updated = $this->update(
            ["last_login_at" => date("Y-m-d H:i:s")],
            "id = :id",
            "id={$this->id}"
        );
        return $updated ? true : false;
    }

    /**
     * Define nova senha (texto plano) aplicando hash
     */
    public function setPassword(string $password): bool
    {
        if (!is_passwd($password)) {
            $min = (defined('CONF_PASSWD_MIN_LEN') ? CONF_PASSWD_MIN_LEN : 6);
            $max = (defined('CONF_PASSWD_MAX_LEN') ? CONF_PASSWD_MAX_LEN : 72);
            $this->message()->warning("A senha deve ter entre {$min} e {$max} caracteres.");
            return false;
        }
        $this->password_hash = passwd($password);
        return true;
    }

    /**
     * Listagem de roles legíveis (para selects/UI)
     */
    public static function getRoles(): array
    {
        self::init();
        return self::$roles_list;
    }

    /**
     * Regras de negócio + persistência
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos (Model::required)
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: perfil, e-mail e senha.");
            return false;
        }

        // E-mail válido
        if (!is_email($this->email)) {
            $this->message()->warning("O e-mail informado é inválido.");
            return false;
        }

        // Unicidade de e-mail
        if (!empty($this->id)) {
            $exists = $this->find("email = :email AND id != :id", "email={$this->email}&id={$this->id}", "id")
                           ->fetch();
            if ($exists) {
                $this->message()->warning("O e-mail informado já está em uso.");
                return false;
            }
        } else {
            if ($this->findByEmail($this->email, "id")) {
                $this->message()->warning("O e-mail informado já está em uso.");
                return false;
            }
        }

        // Se vier campo "password" em memória
        if (!empty($this->password)) {
            if (!$this->setPassword($this->password)) {
                return false;
            }
            unset($this->password);
        }

        return parent::save();
    }
}
