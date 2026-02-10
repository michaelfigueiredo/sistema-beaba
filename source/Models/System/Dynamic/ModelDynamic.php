<?php

namespace Source\Models\System\Dynamic;

use Source\Core\Model;
use Source\Models\System\Lesson\ModelLesson;

/**
 * Class ModelDynamic
 * Gerencia dinâmicas de aprendizagem vinculadas a aulas
 *
 * Tabela: dynamics
 * PK: id (BIGINT UNSIGNED AI)
 * FK: lesson_id → lessons.id (CASCADE)
 */
class ModelDynamic extends Model
{
    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "dynamics",
            ["id"],
            ["lesson_id", "title", "content"]
        );
    }

    /**
     * Bootstrap para popular entidade com validações básicas
     */
    public function bootstrap(
        int $lesson_id,
        string $title,
        string $content,
        string $status = null
    ): ?self {
        // Validação: lesson_id
        if ($lesson_id <= 0) {
            $this->message()->warning("Aula inválida.");
            return null;
        }

        // Validação: title
        $title = trim($title);
        if (mb_strlen($title) < 2 || mb_strlen($title) > 255) {
            $this->message()->warning("O título deve ter entre 2 e 255 caracteres.");
            return null;
        }

        // Validação: content
        $content = trim($content);
        if (empty($content)) {
            $this->message()->warning("O conteúdo é obrigatório.");
            return null;
        }

        $this->lesson_id = $lesson_id;
        $this->title     = $title;
        $this->content   = $content;
        $this->status    = $status ?? self::$STATUS_ACTIVE;

        return $this;
    }

    /**
     * Validação completa de dados (para uso antes de save)
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        $errors = "";

        // lesson_id
        if (empty($data["lesson_id"]) || !is_numeric($data["lesson_id"]) || (int)$data["lesson_id"] <= 0) {
            $errors .= "Referência de aula inválida.<br>";
        }

        // title
        $title = trim((string)($data["title"] ?? ""));
        if (mb_strlen($title) < 2 || mb_strlen($title) > 255) {
            $errors .= "O título deve ter entre 2 e 255 caracteres.<br>";
        }

        // content
        $content = trim((string)($data["content"] ?? ""));
        if (empty($content)) {
            $errors .= "O conteúdo é obrigatório.<br>";
        }

        // status
        if (isset($data["status"])) {
            $validStatuses = [self::$STATUS_ACTIVE, self::$STATUS_INACTIVE];
            if (!in_array($data["status"], $validStatuses)) {
                $errors .= "Status inválido.<br>";
            }
        }

        return $errors ?: null;
    }

    /**
     * Relacionamento: aula
     */
    public function lesson(): ?ModelLesson
    {
        if (empty($this->lesson_id)) {
            return null;
        }
        return (new ModelLesson())->findById($this->lesson_id);
    }

    /**
     * Busca dinâmicas por aula
     */
    public function findByLesson(int $lesson_id, string $columns = "*"): ?array
    {
        return $this->find(
            "lesson_id = :lesson_id",
            "lesson_id={$lesson_id}",
            $columns
        )
            ->order("id ASC")
            ->fetch(true);
    }

    /**
     * Busca dinâmicas ativas por aula
     */
    public function findActiveDynamicsByLesson(int $lesson_id, string $columns = "*"): ?array
    {
        return $this->find(
            "lesson_id = :lesson_id AND status = :status",
            "lesson_id={$lesson_id}&status=" . self::$STATUS_ACTIVE,
            $columns
        )
            ->order("id ASC")
            ->fetch(true);
    }

    /**
     * Regras de negócio + persistência
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos (Model::required)
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: aula, título e conteúdo.");
            return false;
        }

        // Validação: lesson_id
        if ((int)$this->lesson_id <= 0) {
            $this->message()->warning("Aula inválida.");
            return false;
        }

        // Validação: title
        if (mb_strlen((string)$this->title) < 2 || mb_strlen((string)$this->title) > 255) {
            $this->message()->warning("O título deve ter entre 2 e 255 caracteres.");
            return false;
        }

        // Validação: content
        if (empty(trim((string)$this->content))) {
            $this->message()->warning("O conteúdo é obrigatório.");
            return false;
        }

        // Validação: status
        if (!empty($this->status)) {
            $validStatuses = [self::$STATUS_ACTIVE, self::$STATUS_INACTIVE];
            if (!in_array($this->status, $validStatuses)) {
                $this->message()->warning("Status inválido.");
                return false;
            }
        } else {
            $this->status = self::$STATUS_ACTIVE;
        }

        return parent::save();
    }
}
