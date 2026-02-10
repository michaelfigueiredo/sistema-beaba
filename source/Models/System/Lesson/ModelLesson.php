<?php

namespace Source\Models\System\Lesson;

use Source\Core\Model;

/**
 * Class ModelLesson
 *
 * Modelo de negócio para a tabela "lessons".
 *
 * Tabela: lessons
 * PK: id (BIGINT UNSIGNED AI)
 * Colunas:
 *  - module_id  (BIGINT UNSIGNED)   [obrigatória]
 *  - title      (VARCHAR 255)       [obrigatória]
 *  - video_url  (VARCHAR 2048)      [opcional, URL válida]
 *  - pdf_url    (VARCHAR 2048)      [opcional, URL válida]
 *  - ord        (INT UNSIGNED)      [opcional, >= 0]
 *  - reward     (VARCHAR 45)        [opcional]
 *  - created_at (TIMESTAMP)
 *  - updated_at (TIMESTAMP)
 *  - deleted_at (TIMESTAMP)         [soft delete, se suportado pelo Model base]
 */
class ModelLesson extends Model
{
    /** @var int Ordem padrão quando não informada */
    public const DEFAULT_ORD = 0;

    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "lessons",
            ["id"],                    // campos protegidos
            ["module_id", "title"]     // campos obrigatórios
        );
    }

    /**
     * Bootstrap para popular a entidade com validações básicas.
     *
     * @param int         $moduleId
     * @param string      $title
     * @param string      $description
     * @param string|null $videoUrl
     * @param string|null $pdfUrl
     * @param int|null    $ord
     * @param string|null $reward
     * @return self|null
     */
    public function bootstrap(
        int $moduleId,
        string $title,
        string $description,
        ?string $videoUrl = null,
        ?string $pdfUrl = null,
        ?int $ord = null,
        ?string $reward = null
    ): ?self {
        $errors = self::validateData([
            "module_id" => $moduleId,
            "title" => $title,
            "description" => $description,
            "video_url" => $videoUrl,
            "pdf_url" => $pdfUrl,
            "ord" => $ord,
            "reward" => $reward
        ], "insert");

        if (!empty($errors)) {
            $this->message()->warning($errors);
            return null;
        }

        $this->module_id = $moduleId;
        $this->title = trim($title);
        $this->slug = str_slug($title);
        $this->description = trim($description);
        $this->video_url = self::sanitizeUrl($videoUrl);
        $this->pdf_url = self::sanitizeUrl($pdfUrl);
        $this->ord = is_null($ord) ? self::DEFAULT_ORD : max(0, (int)$ord);
        $this->reward = self::normalizeReward($reward);

        return $this;
    }

    /**
     * Validação centralizada de dados para insert/update.
     *
     * @param array  $data
     * @param string $action
     * @return string|null Mensagens de erro acumuladas ou null quando válido
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        $errors = "";

        // module_id
        if (!isset($data["module_id"]) || !is_numeric($data["module_id"]) || (int)$data["module_id"] <= 0) {
            $errors .= "Módulo inválido.<br>";
        }

        // title
        $title = (string)($data["title"] ?? "");
        if (empty(trim($title)) || mb_strlen($title) > 255) {
            $errors .= "Título é obrigatório e deve ter no máximo 255 caracteres.<br>";
        }

        // video_url
        if (!empty($data["video_url"])) {
            if (!self::isValidUrl($data["video_url"], 2048)) {
                $errors .= "URL do vídeo inválida ou maior que 2048 caracteres.<br>";
            }
        }

        // pdf_url
        if (!empty($data["pdf_url"])) {
            if (!self::isValidUrl($data["pdf_url"], 2048)) {
                $errors .= "URL do PDF inválida ou maior que 2048 caracteres.<br>";
            }
        }

        // ord (opcional)
        if (isset($data["ord"])) {
            if (!is_numeric($data["ord"]) || (int)$data["ord"] < 0) {
                $errors .= "A ordem deve ser um inteiro não negativo.<br>";
            }
        }

        // reward (opcional)
        if (array_key_exists("reward", $data)) {
            $reward = trim((string)$data["reward"]);
            if (mb_strlen($reward) > 45) {
                $errors .= "A recompensa deve ter no maximo 45 caracteres.<br>";
            }
        }

        return $errors ?: null;
    }

    /**
     * Persistência com regras de negócio.
     *
     * @return bool
     */
    public function save(): bool
    {
        // Campos obrigatórios (Model::required)
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: módulo e título.");
            return false;
        }

        // Normaliza URLs
        $this->video_url = self::sanitizeUrl($this->video_url);
        $this->pdf_url = self::sanitizeUrl($this->pdf_url);

        // Normaliza ord
        $this->ord = max(0, (int)($this->ord ?? self::DEFAULT_ORD));
        $this->reward = self::normalizeReward($this->reward);

        return parent::save();
    }

    /**
     * Busca todas as aulas de um módulo ordenadas por "ord" e depois "id".
     *
     * @param int    $moduleId
     * @param string $columns
     * @return array|null
     */
    public function findByModule(int $moduleId, string $columns = "*"): ?array
    {
        $moduleId = (int)$moduleId;
        $find = $this->find("module_id = :mid", "mid={$moduleId}", $columns)
            ->order("ord ASC, id ASC");

        $list = $find->fetch(true);
        return $list ?: null;
    }

    /**
     * Move uma aula para uma nova posição dentro do seu módulo.
     * Observação: abordagem simples; a UI deve atualizar a listagem/ordenação.
     *
     * @param int $newOrd
     * @return bool
     */
    public function moveToOrder(int $newOrd): bool
    {
        if (empty($this->id) || empty($this->module_id)) {
            $this->message()->warning("Aula inválida para reordenar.");
            return false;
        }

        $newOrd = max(0, $newOrd);
        $this->ord = $newOrd;
        return $this->save();
    }

    /**
     * Validação simples para strings de URL.
     *
     * @param string|null $url
     * @param int         $max
     * @return bool
     */
    private static function isValidUrl(?string $url, int $max = 2048): bool
    {
        $url = (string)$url;
        if (mb_strlen($url) > $max) {
            return false;
        }

        // Aceita apenas http/https
        $valid = filter_var($url, FILTER_VALIDATE_URL);
        if (!$valid) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        return in_array($scheme, ["http", "https"], true);
    }

    /**
     * Normaliza a URL ou retorna null quando vazia.
     *
     * @param string|null $url
     * @return string|null
     */
    private static function sanitizeUrl(?string $url): ?string
    {
        $url = trim((string)$url);
        if ($url === "") {
            return null;
        }
        return $url;
    }

    /**
     * Normaliza a recompensa removendo espacos excedentes.
     *
     * @param string|null $reward
     * @return string|null
     */
    private static function normalizeReward(?string $reward): ?string
    {
        $value = trim((string)$reward);
        return $value === "" ? null : $value;
    }


    /**
     * Busca a próxima aula de um módulo.
     *
     * @return ?ModelLesson
     */
    public function next(): ?ModelLesson
    {
        $ord = $this->ord + 1;
        return $this->find("module_id = :mid AND ord = :ord", "mid={$this->module_id}&ord={$ord}")->limit(1)->fetch();
    }
}



