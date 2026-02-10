<?php

declare(strict_types=1);

namespace Source\Models\System\Student;

use Source\Core\Model;
use Source\Models\System\Classroom\ModelClassroom;
use Source\Models\System\Guardian\ModelGuardian;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelStudent
 * Gerencia alunos vinculados a escolas
 *
 * Tabela: students
 * PK: id (BIGINT UNSIGNED AI)
 * FK: school_id (BIGINT UNSIGNED)
 * Unicidade de negócio: name por escola (school_id + name) quando não soft-deleted
 *
 * Colunas principais:
 * - id, school_id, name, avatar, classroom_id, created_at, updated_at, deleted_at
 */
class ModelStudent extends Model
{
    /**
     * Construtor: define tabela, campos protegidos e obrigatórios
     */
    public function __construct()
    {
        parent::__construct(
            "students",
            ["id"],
            ["school_id", "name", "classroom_id"]
        );
    }

    /**
     * Bootstrap da entidade com validações básicas
     * Retorna null quando ocorrer erro de validação (mensagem já setada)
     */
    public function bootstrap(
        int $school_id,
        string $name,
        int $classroom_id,
        ?string $avatar = null
    ): ?self {
        $name = trim($name);
        $avatar = $avatar !== null ? trim($avatar) : null;

        // Validação: school_id
        if ($school_id <= 0) {
            $this->message()->warning("Escola inválida.");
            return null;
        }

        /** @var ?ModelSchool $school */
        $school = (new ModelSchool())->findById($school_id);
        if ($school === null) {
            $this->message()->warning("Escola inválida.");
            return null;
        }

        // Validação: name (2-255 caracteres)
        if (mb_strlen($name) < 2 || mb_strlen($name) > 255) {
            $this->message()->warning("O nome do aluno deve ter entre 2 e 255 caracteres.");
            return null;
        }

        $classroom = (new ModelClassroom())->findById($classroom_id);
        if ($classroom === null) {
            $this->message()->warning("Série/Ano inválida.");
            return null;
        }

        // Validação: avatar (opcional, até 2048 caracteres)
        if ($avatar !== null && mb_strlen($avatar) > 2048) {
            $this->message()->warning("O caminho/URL do avatar deve ter até 2048 caracteres.");
            return null;
        }

        $this->school_id        = $school->id;
        $this->name             = $name;
        $this->classroom_id     = $classroom_id;
        $this->avatar           = $avatar;

        return $this;
    }

    /**
     * Validação centralizada de dados (antes de save/insert/update)
     * Retorna string com erros ou null quando válido
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        $errors = "";

        // name
        $name = trim((string)($data["name"] ?? ""));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 255) {
            $errors .= "O nome do aluno deve ter entre 2 e 255 caracteres.<br>";
        }

        // classroom_id
        $gy = trim((string)($data["classroom_id"] ?? ""));
        if ($gy === "" || mb_strlen($gy) > 20) {
            $errors .= "O campo 'classroom_id' deve ter até 20 caracteres.<br>";
        }
        
        return $errors ?: null;
    }

    /**
     * Busca aluno por nome dentro de uma escola (ignorando soft-deleted)
     */
    public function findByNameInSchool(int $school_id, string $name, string $columns = "*"): ?self
    {
        $name = trim($name);
        $find = $this->find(
            "school_id = :sid AND name = :name AND deleted_at IS NULL",
            "sid={$school_id}&name={$name}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * findByGuardian function
     *
     * @param ModelGuardian $guardian
     * @return self|null
     */
    public function findByGuardian(ModelGuardian $guardian): ?self
    {
        return $this->find("id = :id", "id={$guardian->student_id}")->fetch();
    }

    /**
     * Regras de negócio + persistência com checagem de unicidade segura
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos (Model::required)
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: escola, nome e ano/série.");
            return false;
        }

        // Validação: school_id
        if ((int)$this->school_id <= 0) {
            $this->message()->warning("Escola inválida.");
            return false;
        }

        // Validação: name (2-255 caracteres)
        if (mb_strlen((string)$this->name) < 2 || mb_strlen((string)$this->name) > 255) {
            $this->message()->warning("O nome do aluno deve ter entre 2 e 255 caracteres.");
            return false;
        }

        // Validação: classroom_id (até 20 caracteres)
        if (empty($this->classroom_id) || mb_strlen((string)$this->classroom_id) > 20) {
            $this->message()->warning("O campo 'classroom_id' deve ter até 20 caracteres.");
            return false;
        }

        // Validação: avatar (opcional, até 2048 caracteres)
        if (!empty($this->avatar) && mb_strlen((string)$this->avatar) > 2048) {
            $this->message()->warning("O caminho/URL do avatar deve ter até 2048 caracteres.");
            return false;
        }

        // // Unicidade de negócio: name por escola (quando não soft-deleted)
        // if (!empty($this->id)) {
        //     $exists = $this->find(
        //         "school_id = :sid AND name = :name AND id != :id AND deleted_at IS NULL",
        //         "sid={$this->school_id}&name={$this->name}&id={$this->id}",
        //         "id"
        //     )->fetch();
        // } else {
        //     $exists = $this->find(
        //         "school_id = :sid AND name = :name AND deleted_at IS NULL",
        //         "sid={$this->school_id}&name={$this->name}",
        //         "id"
        //     )->fetch();
        // }

        // if ($exists) {
        //     $this->message()->warning("Já existe um aluno com este nome na escola selecionada.");
        //     return false;
        // }

        return parent::save();
    }

    /**
     * Exclusão lógica (preenche deleted_at com NOW())
     */
    public function softDelete(): bool
    {
        if (empty($this->id)) {
            $this->message()->warning("Aluno inválido para exclusão.");
            return false;
        }

        $updated = $this->update(
            ["deleted_at" => date("Y-m-d H:i:s")],
            "id = :id",
            "id={$this->id}"
        );
        return (bool)$updated;
    }

    /**
     * Normaliza URL pública do avatar (se necessário)
     * Não persiste; apenas ajusta o valor em memória
     */
    public function normalizeAvatarUrl(string $basePublicUrl): void
    {
        $avatar = (string)($this->avatar ?? "");

        if ($avatar !== "" && stripos($avatar, "http://") === false && stripos($avatar, "https://") === false) {
            $this->avatar = rtrim($basePublicUrl, "/") . "/" . ltrim($avatar, "/");
        }
    }

}