<?php

namespace Source\Models\System\Guardian;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelGuardian
 * Gerencia registros da tabela `guardians`
 *
 * Tabela: guardians
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * UNIQUE: (student_id, email)
 */
class ModelGuardian extends Model
{
    public function __construct()
    {
        parent::__construct("guardians", ["id"], ["student_id", "name", "email"]);
    }

    /**
     * Preenche dados principais do responsável
     */
    public function bootstrap(
        int $user_id,
        int $student_id,
        string $name,
        string $email,
        ?string $whatsapp = null
    ): ?self {
        $name = trim($name);
        $email = strtolower(trim($email));

        if ($name === "" || $email === "") {
            $this->message()->warning("Nome e e-mail do responsável são obrigatórios.");
            return null;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->message()->warning("E-mail informado é inválido.");
            return null;
        }

        if (!empty($whatsapp) && !preg_match("/^[0-9]{8,20}$/", preg_replace('/\D/', '', $whatsapp))) {
            $this->message()->warning("O WhatsApp informado é inválido.");
            return null;
        }

        $this->user_id = $user_id;
        $this->student_id = $student_id;
        $this->name = $name;
        $this->email = $email;
        $this->whatsapp = $whatsapp;

        return $this;
    }

    /**
     * Busca responsáveis de um aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?ModelGuardian
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->fetch();
    }

    /**
     * Busca responsável por e-mail dentro de um aluno
     */
    public function findByEmail(string $email): ?self
    {
        $email = strtolower(trim($email));
        if ($email === "") {
            return null;
        }

        $find = $this->find(
            "email = :email",
            "email={$email}"
        );

        return $find->fetch();
    }

    /**
     * Relacionamento: aluno associado
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }

        return (new ModelStudent())->findById($this->student_id);
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: aluno, nome e e-mail.");
            return false;
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->message()->warning("E-mail informado é inválido.");
            return false;
        }

        // validar unicidade (student_id + email)
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND email = :email AND id != :id",
                "student_id={$this->student_id}&email={$this->email}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Este e-mail já está cadastrado para o aluno.");
                return false;
            }
        } else {
            if ($this->findByEmail($this->student_id, $this->email, "id")) {
                $this->message()->warning("Este e-mail já está cadastrado para o aluno.");
                return false;
            }
        }

        return parent::save();
    }
}
