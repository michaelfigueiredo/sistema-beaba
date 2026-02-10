<?php

namespace Source\Models\System\Lesson;

use Source\Core\Model;
use Source\Models\System\Student\ModelStudent;

/**
 * Class ModelLessonCompletion
 * Gerencia registros da tabela `lesson_completions`
 *
 * Tabela: lesson_completions
 * PK: id (BIGINT UNSIGNED AI)
 * FK: student_id → students.id (CASCADE)
 * FK: lesson_id → lessons.id (CASCADE)
 * UNIQUE: (student_id, lesson_id)
 */
class ModelLessonCompletion extends Model
{
    public function __construct()
    {
        parent::__construct("lesson_completions", ["id"], ["student_id", "lesson_id"]);
    }

    /**
     * Preenche dados principais da conclusão de lição
     */
    public function bootstrap(int $student_id, int $lesson_id): ?self
    {
        $this->student_id = $student_id;
        $this->lesson_id  = $lesson_id;

        return $this;
    }

    /**
     * Busca conclusão por aluno e lição
     */
    public function findByStudentLesson(int $student_id, int $lesson_id, string $columns = "*"): ?self
    {
        $find = $this->find(
            "student_id = :student_id AND lesson_id = :lesson_id",
            "student_id={$student_id}&lesson_id={$lesson_id}",
            $columns
        );
        return $find->fetch();
    }

    /**
     * Lista conclusões de um aluno
     */
    public function findByStudent(int $student_id, string $columns = "*"): ?array
    {
        return $this->find("student_id = :student_id", "student_id={$student_id}", $columns)
            ->order("completed_at DESC")
            ->fetch(true);
    }

    /**
     * Lista conclusões de uma lição
     */
    public function findByLesson(int $lesson_id, string $columns = "*"): ?array
    {
        return $this->find("lesson_id = :lesson_id", "lesson_id={$lesson_id}", $columns)
            ->order("completed_at DESC")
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

    public function lesson(): ?ModelLesson
    {
        if (empty($this->lesson_id)) {
            return null;
        }
        return (new ModelLesson())->findById($this->lesson_id);
    }

    /**
     * Persistência com validação de unicidade
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Aluno e lição são obrigatórios.");
            return false;
        }

        // evitar duplicação
        if (!empty($this->id)) {
            $exists = $this->find(
                "student_id = :student_id AND lesson_id = :lesson_id AND id != :id",
                "student_id={$this->student_id}&lesson_id={$this->lesson_id}&id={$this->id}",
                "id"
            )->fetch();
            if ($exists) {
                $this->message()->warning("Este aluno já concluiu esta lição.");
                return false;
            }
        } else {
            if ($this->findByStudentLesson($this->student_id, $this->lesson_id, "id")) {
                $this->message()->warning("Este aluno já concluiu esta lição.");
                return false;
            }
        }

        return parent::save();
    }
}
