<?php

namespace Source\Models\System\Enrollment;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Classroom\ModelClassroom;

/**
 * Class ModelEnrollment
 * Gerencia registros da tabela `enrollments`
 *
 * Tabela: enrollments
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * FK: classroom_id → classrooms.id (CASCADE)
 * UNIQUE: (student_id, classroom_id)
 */
class ModelEnrollment extends Model
{
    /** Status possíveis */
    public const STATUS_ACTIVE      = "active";
    public const STATUS_INACTIVE    = "inactive";
    public const STATUS_TRANSFERRED = "transferred";

    /** Lista legível */
    private static array $status_list = [
        self::STATUS_ACTIVE      => "Ativo",
        self::STATUS_INACTIVE    => "Inativo",
        self::STATUS_TRANSFERRED => "Transferido",
    ];

    public function __construct()
    {
        parent::__construct("enrollments", ["id"], ["student_id", "classroom_id", "status"]);
    }

    /**
     * Preenche dados principais da matrícula
     */
    public function bootstrap(
        int $student_id,
        int $classroom_id,
        string $status = self::STATUS_ACTIVE
    ): ?self {
        if (!array_key_exists($status, self::$status_list)) {
            $this->message()->warning("Status de matrícula inválido.");
            return null;
        }

        $this->student_id   = $student_id;
        $this->classroom_id = $classroom_id;
        $this->status       = $status;

        return $this;
    }

    /**
     * Busca matrícula por aluno e turma
     */
    public function findByStudentClassroom(int $student_id, int $classroom_id, string $columns = "*"): ?self
    {
        $find = $this->find(
            "student_id = :student_id AND classroom_id = :classroom_id",
            "student_id={$student_id}&classroom_id={$classroom_id}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Busca todas as matrículas de um aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Busca todas as matrículas de uma turma
     */
    public function findByClassroom(int $classroom_id, string $columns = "*"): ?array
    {
        return $this->find("classroom_id = :classroom_id", "classroom_id={$classroom_id}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Relacionamentos
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }
        return (new ModelStudent())->findById($this->student_id);
    }

    public function classroom(): ?ModelClassroom
    {
        if (empty($this->classroom_id)) {
            return null;
        }
        return (new ModelClassroom())->findById($this->classroom_id);
    }

    /**
     * Lista de status disponíveis
     */
    public static function getStatusList(): array
    {
        return self::$status_list;
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Aluno, turma e status são obrigatórios.");
            return false;
        }

        if (!array_key_exists($this->status, self::$status_list)) {
            $this->message()->warning("Status inválido para matrícula.");
            return false;
        }

        // Validar unicidade (student_id + classroom_id)
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND classroom_id = :classroom_id AND id != :id",
                "student_id={$this->student_id}&classroom_id={$this->classroom_id}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Este aluno já está matriculado nesta turma.");
                return false;
            }
        } else {
            if ($this->findByStudentClassroom($this->student_id, $this->classroom_id, "id")) {
                $this->message()->warning("Este aluno já está matriculado nesta turma.");
                return false;
            }
        }

        return parent::save();
    }
}
