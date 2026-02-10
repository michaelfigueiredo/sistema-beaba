<?php

namespace Source\Models\System\License;

use Source\Core\Model;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelLicense
 * Gerencia registros da tabela `licenses`
 *
 * Exemplo de estrutura esperada:
 * id BIGINT UNSIGNED PK AI
 * school_id BIGINT UNSIGNED FK → schools.id
 * expires_at DATE NOT NULL
 * created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 */
class ModelLicense extends Model
{

    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct("licenses", ["id"], ["school_id", "plan_id", "start_at"]);

        self::init();
    }

    /**
     * Preenche dados principais da licença
     */
    public function bootstrap(int $school_id, int $plan_id, string $status, string $start_at): ?self
    {
        if (empty($school_id) || empty($plan_id)) {
            $this->message()->warning("Escola e plano são obrigatórios.");
            return null;
        }

        $this->school_id  = $school_id;
        $this->plan_id    = $plan_id;
        $this->start_at  = date_fmt_back($start_at) ?? date("Y-m-d");
        $this->status     = $status ?? self::$STATUS_ACTIVE;

        return $this;
    }

    /**
     * Relacionamento: escola da licença
     */
    public function school(): ?ModelSchool
    {
        if (empty($this->school_id)) {
            return null;
        }
        return (new ModelSchool())->findById($this->school_id);
    }

    /**
     * Persistência com validação
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Campos obrigatórios não preenchidos.");
            return false;
        }

        if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $this->start_at)) {
            $this->message()->warning("Data de expiração inválida (formato esperado: YYYY-MM-DD).");
            return false;
        }

        return parent::save();
    }

    /**
     * Validação completa de dados da licença
     *
     * @param array $data   Dados recebidos (ex.: $_POST)
     * @param string $action "insert" ou "update"
     * @return ?string Retorna string com mensagens de erro (se houver), ou null se válido
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        $errors = "";

        // ID (obrigatório em update)
        if ($action === "update") {
            $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                $errors .= "ID de licença inválido.<br>";
            }
        }

        // Escola
        $school_id = filter_var($data["school_id"] ?? null, FILTER_VALIDATE_INT);
        if (!$school_id) {
            $errors .= "Escola obrigatória.<br>";
        } else {
            $school = (new ModelSchool())->findById($school_id);
            if (!$school) {
                $errors .= "Escola não encontrada.<br>";
            }
        }

        if($action === "insert") {
            // Verificar se a escola tem licenca ativa
            if($school) {
                $license = (new ModelLicense())->findBySchool($school);
                if($license) {
                    $errors .= "Escola já possui uma licença ativa.<br>";
                }
            }
        }

        // Plano
        $plan_id = filter_var($data["plan_id"] ?? null, FILTER_VALIDATE_INT);
        if (!$plan_id) {
            $errors .= "Plano obrigatório.<br>";
        } else {
            $plan = (new \Source\Models\System\Plans\ModelPlans())->findById($plan_id);
            if (!$plan) {
                $errors .= "Plano não encontrado.<br>";
            }
        }

        return $errors ?: null;
    }

    /**
     * findBySchool function
     *
     * @param ModelSchool $school
     * @return ModelLicense|null
     */
    public function findBySchool(ModelSchool $school): ?ModelLicense
    {
        return (new ModelLicense())->find("school_id = :school_id", "school_id={$school->id}")->fetch();
    }


}
