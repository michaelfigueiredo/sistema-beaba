<?php

namespace Source\Models\System\Teacher;

use Source\Core\Model;
use Source\Models\System\User\ModelUser;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelTeacher
 * Gerencia registros da tabela `teachers`
 *
 * Tabela: teachers
 * PK: id (BIGINT UNSIGNED AI)
 * FK: user_id → users.id
 * FK: school_id → schools.id
 */
class ModelTeacher extends Model
{
    public function __construct()
    {
        parent::__construct("teachers", ["id"], ["user_id", "school_id", "name", "email"]);
    }

    /**
     * Preenche dados principais do professor
     *
     * @param int $userId ID do usuário (role=professor)
     * @param int $schoolId ID da escola
     * @param string $name Nome do professor
     * @param string $email E-mail do professor
     * @param string|null $phone Telefone
     * @param string|null $specialization Área de especialização
     * @param string|null $bio Biografia
     * @return ModelTeacher|null
     */
    public function bootstrap(
        int $userId,
        int $schoolId,
        string $name,
        string $email,
        ?string $phone = null,
        ?string $specialization = null,
        ?string $bio = null
    ): ?self {
        $name = trim($name);
        $email = strtolower(trim($email));

        if ($name === "" || $email === "") {
            $this->message()->warning("Nome e e-mail do professor são obrigatórios.");
            return null;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->message()->warning("E-mail informado é inválido.");
            return null;
        }

        if (!empty($phone)) {
            $phoneClean = preg_replace('/\D/', '', $phone);
            if (!preg_match("/^[0-9]{10,11}$/", $phoneClean)) {
                $this->message()->warning("O telefone informado é inválido.");
                return null;
            }
        }

        $this->user_id = $userId;
        $this->school_id = $schoolId;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->specialization = $specialization;
        $this->bio = $bio;

        return $this;
    }

    /**
     * Busca professores de uma escola
     *
     * @param int $schoolId
     * @param string $columns
     * @return array|null
     */
    public function findBySchool(int $schoolId, string $columns = "*"): ?array
    {
        return $this->find(
            "school_id = :school_id AND deleted_at IS NULL",
            "school_id={$schoolId}",
            $columns
        )->fetch(true);
    }

    /**
     * Busca professor por user_id
     *
     * @param int $userId
     * @param string $columns
     * @return ModelTeacher|null
     */
    public function findByUser(int $userId, string $columns = "*"): ?self
    {
        return $this->find(
            "user_id = :user_id AND deleted_at IS NULL",
            "user_id={$userId}",
            $columns
        )->fetch();
    }

    /**
     * Busca professor por e-mail dentro de uma escola
     *
     * @param int $schoolId
     * @param string $email
     * @return ModelTeacher|null
     */
    public function findByEmailInSchool(int $schoolId, string $email): ?self
    {
        $email = strtolower(trim($email));
        if ($email === "") {
            return null;
        }

        return $this->find(
            "school_id = :school_id AND email = :email AND deleted_at IS NULL",
            "school_id={$schoolId}&email={$email}"
        )->fetch();
    }

    /**
     * Relacionamento: usuário associado
     *
     * @return ModelUser|null
     */
    public function user(): ?ModelUser
    {
        if (empty($this->user_id)) {
            return null;
        }

        return (new ModelUser())->findById($this->user_id);
    }

    /**
     * Relacionamento: escola associada
     *
     * @return ModelSchool|null
     */
    public function school(): ?ModelSchool
    {
        if (empty($this->school_id)) {
            return null;
        }

        return (new ModelSchool())->findById($this->school_id);
    }

    /**
     * Validação de dados para insert/update
     *
     * @param array $data
     * @param string $action "insert" ou "update"
     * @return string|null Mensagem de erro ou null se válido
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        // Nome obrigatório
        if (empty($data["name"]) || trim($data["name"]) === "") {
            return "O nome do professor é obrigatório.";
        }

        if (strlen(trim($data["name"])) < 3) {
            return "O nome do professor deve ter no mínimo 3 caracteres.";
        }

        // E-mail obrigatório e válido
        if (empty($data["email"]) || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            return "Informe um e-mail válido.";
        }

        // Telefone (opcional, mas se informado deve ser válido)
        if (!empty($data["phone"])) {
            $phoneClean = preg_replace('/\D/', '', $data["phone"]);
            if (!preg_match("/^[0-9]{10,11}$/", $phoneClean)) {
                return "O telefone deve ter 10 ou 11 dígitos.";
            }
        }

        return null;
    }

    /**
     * Persistência com validações adicionais
     *
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: usuário, escola, nome e e-mail.");
            return false;
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->message()->warning("E-mail informado é inválido.");
            return false;
        }

        // Validar unicidade do e-mail dentro da escola
        if (!empty($this->id)) {
            // Update: verificar se outro professor na mesma escola tem o mesmo e-mail
            $exists = $this->find(
                "school_id = :school_id AND email = :email AND id != :id AND deleted_at IS NULL",
                "school_id={$this->school_id}&email={$this->email}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Este e-mail já está cadastrado para outro professor nesta escola.");
                return false;
            }
        } else {
            // Insert: verificar se já existe na escola
            $exists = $this->findByEmailInSchool($this->school_id, $this->email);
            if ($exists) {
                $this->message()->warning("Este e-mail já está cadastrado para outro professor nesta escola.");
                return false;
            }
        }

        return parent::save();
    }
}
