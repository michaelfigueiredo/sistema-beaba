<?php

namespace Source\Models\System\Classroom;

use Source\Core\Model;

/**
 * Class ModelClassroom
 * Gerencia turmas/salas de aula
 *
 * Tabela: classrooms
 * PK: id (BIGINT UNSIGNED AI)
 * FK: school_id (BIGINT UNSIGNED)
 * UNIQUE (lógica de negócio): name por escola (school_id + name)
 *
 * Colunas principais:
 * - id, school_id, name, grade_year, created_at, updated_at, deleted_at
 */
class ModelClassroom extends Model
{
    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "classrooms",
            ["id"],                         // protegidos
            ["school_id", "name", "grade_year"] // obrigatórios
        );
    }

    /**
     * Bootstrap para popular entidade com validações básicas
     */
    public function bootstrap(
        int    $school_id,
        string $name,
        string $grade_year
    ): ?self {
        $name = trim($name);
        $grade_year = trim($grade_year);

        if ($school_id <= 0) {
            $this->message()->warning("Escola inválida.");
            return null;
        }

        if (mb_strlen($name) < 2 || mb_strlen($name) > 255) {
            $this->message()->warning("O nome da turma deve ter entre 2 e 255 caracteres.");
            return null;
        }

        if (mb_strlen($grade_year) < 1 || mb_strlen($grade_year) > 20) {
            $this->message()->warning("O campo 'série/ano' deve ter até 20 caracteres.");
            return null;
        }

        $this->school_id  = $school_id;
        $this->name       = $name;
        $this->grade_year = $grade_year;

        return $this;
    }

    /**
     * Validação completa de dados (para uso antes de save)
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        $errors = "";

        // name
        $name = trim((string)($data["name"] ?? ""));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 255) {
            $errors .= "O nome da turma deve ter entre 2 e 255 caracteres.<br>";
        }

        // grade_year
        $gy = trim((string)($data["grade_year"] ?? ""));
        if ($gy === "" || mb_strlen($gy) > 20) {
            $errors .= "O campo 'série/ano' deve ter até 20 caracteres.<br>";
        }

        return $errors ?: null;
    }

    /**
     * Busca por nome dentro de uma escola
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
     * Regras de negócio + persistência
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: escola, nome e série/ano.");
            return false;
        }

        // Validações de tamanho/consistência
        if ((int)$this->school_id <= 0) {
            $this->message()->warning("Escola inválida.");
            return false;
        }
        if (mb_strlen($this->name) < 2 || mb_strlen($this->name) > 255) {
            $this->message()->warning("O nome da turma deve ter entre 2 e 255 caracteres.");
            return false;
        }
        if (empty($this->grade_year) || mb_strlen($this->grade_year) > 20) {
            $this->message()->warning("O campo 'série/ano' deve ter até 20 caracteres.");
            return false;
        }

        // Unicidade de nome por escola (ignora registros soft-deleted)
        if (!empty($this->id)) {
            $exists = $this->find(
                "school_id = :sid AND name = :name AND id != :id AND deleted_at IS NULL",
                "sid={$this->school_id}&name={$this->name}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe uma turma com este nome nesta escola.");
                return false;
            }
        } else {
            $exists = $this->find(
                "school_id = :sid AND name = :name AND deleted_at IS NULL",
                "sid={$this->school_id}&name={$this->name}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Já existe uma turma com este nome nesta escola.");
                return false;
            }
        }

        return parent::save();
    }

    /**
     * Soft delete (preenche deleted_at com NOW)
     */
    public function softDelete(): bool
    {
        if (empty($this->id)) {
            $this->message()->warning("Turma inválida para exclusão.");
            return false;
        }

        $updated = $this->update(
            ["deleted_at" => date("Y-m-d H:i:s")],
            "id = :id",
            "id={$this->id}"
        );

        return $updated ? true : false;
    }
}
