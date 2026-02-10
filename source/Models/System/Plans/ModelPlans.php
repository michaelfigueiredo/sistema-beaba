<?php

namespace Source\Models\System\Plans;

use Source\Core\Model;

/**
 * Class ModelPlans
 * Gerencia planos do sistema
 *
 * Tabela: plans
 * PK: id (INT UNSIGNED AI)
 * UNIQUE: name
 */
class ModelPlans extends Model
{
    /** ===== Domínio: Status ===== */
    public static string $STATUS_PLANS_ACTIVE   = 'active';
    public static string $STATUS_PLANS_INACTIVE = 'inactive';
    public static string $STATUS_PLANS_EXPIRED = 'expired';

    /** @var array Lista de status legíveis */
    private static array $status_list = [];

    /**
     * Inicializador estático
     */
    public static function init(): void
    {
        if (empty(self::$status_list)) {
            self::$status_list = [
                self::$STATUS_PLANS_ACTIVE   => 'Ativo',
                self::$STATUS_PLANS_INACTIVE => 'Inativo',
                self::$STATUS_PLANS_EXPIRED => 'Expirado'
            ];
        }
    }

    /**
     * Construtor
     */
    public function __construct()
    {
        self::init(); // garante que status_list foi inicializado

        parent::__construct(
            "plans",
            ["id", "created_at", "updated_at"],      // protegidos
            ["name", "price", "students", "status"]  // obrigatórios
        );
    }

    /**
     * Bootstrap para popular entidade
     */
    public function bootstrap(
        string $name,
        float|int|string $price,
        int $students = 0,
        string $status = 'active'
    ): ?self {
        self::init();

        $this->name   = trim($name);
        $this->setPrice($price);
        $this->students = $students;
        $this->status = $status;

        return $this;
    }

    /**
     * Validação completa de dados (para uso antes de save)
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        self::init();
        $errors = "";

        // Nome
        if (empty($data["name"])) {
            $errors .= "O nome do plano é obrigatório.<br>";
        } elseif (mb_strlen((string)$data["name"]) > 100) {
            $errors .= "O nome do plano deve ter no máximo 100 caracteres.<br>";
        }

        // Preço
        $price = $data["price"] ?? null;
        $numeric = str_replace(['.', ','], ['', '.'], (string)$price);
        if ($price === null || !is_numeric($numeric)) {
            $errors .= "O preço deve ser numérico.<br>";
        } elseif ((float)$numeric < 0) {
            $errors .= "O preço não pode ser negativo.<br>";
        }

        // Alunos
        $students = $data["students"] ?? null;
        if($students === null) {
            $errors .= "O número de alunos é obrigatório.<br>";
        }

        if ($students !== null && !is_numeric($students)) {
            $errors .= "O número de alunos deve ser numérico.<br>";
        }

        // Status
        if (empty($data["status"]) || !array_key_exists($data["status"], self::$status_list)) {
            $errors .= "O status do plano é inválido.<br>";
        }

        return $errors ?: null;
    }

    /**
     * Busca por nome
     */
    public function findByName(string $name, string $columns = "*"): ?self
    {
        $name = trim($name);
        $find = $this->find("name = :n", "n={$name}", $columns);
        return $find->fetch();
    }

    /**
     * Retorna preço como float
     */
    public function priceAsFloat(): float
    {
        return (float) number_format((float)$this->price, 2, '.', '');
    }

    /**
     * setPrice function
     * Define preço de forma segura
     *
     * @param [type] $price
     * @return void
     */
    public function setPrice($price): void
    {
        $price = clear_price($price);
        $this->price = fmt_currency($price);
    }

    /**
     * Define status de forma segura
     */
    public function setStatus(string $status): bool
    {
        self::init();

        if (!array_key_exists($status, self::$status_list)) {
            $this->message()->warning("Status de plano inválido.");
            return false;
        }
        $this->status = $status;
        return true;
    }

    /**
     * Lista de status legíveis (para selects/UI)
     */
    public static function getStatusList(): array
    {
        self::init();
        return self::$status_list;
    }

    /**
     * Regras de negócio + persistência
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: nome, preço e status.");
            return false;
        }

        // Nome
        if (empty($this->name) || mb_strlen((string)$this->name) > 100) {
            $this->message()->warning("O nome do plano é inválido ou muito longo.");
            return false;
        }

        // Preço
        if (!is_numeric((float)$this->price) || (float)$this->price < 0) {
            $this->message()->warning("O preço do plano é inválido.");
            return false;
        }

        // Status
        if (!array_key_exists($this->status, self::$status_list)) {
            $this->message()->warning("O status do plano é inválido.");
            return false;
        }

        // Unicidade do nome
        if (!empty($this->id)) {
            $exists = $this->find("name = :n AND id != :id", "n={$this->name}&id={$this->id}", "id")->fetch();
            if ($exists) {
                $this->message()->warning("Já existe um plano com esse nome.");
                return false;
            }
        } else {
            if ($this->findByName($this->name, "id")) {
                $this->message()->warning("Já existe um plano com esse nome.");
                return false;
            }
        }

        return parent::save();
    }
}
