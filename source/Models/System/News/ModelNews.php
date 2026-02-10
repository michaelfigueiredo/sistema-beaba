<?php

namespace Source\Models\System\News;

use Source\Core\Model;
use Source\Models\System\School\ModelSchool;

/**
 * Class ModelNews
 * Gerencia notícias do sistema
 *
 * Tabela: news
 * PK: id (BIGINT UNSIGNED AI)
 * 
 * Colunas principais:
 * - id, title, body, starts_at, ends_at, audience, created_at
 * 
 * Audience: 'all', 'responsavel', 'aluno', 'gestor_escola'
 */
class ModelNews extends Model
{
    /** ===== Domain: Audience Types ===== */
    public static string $AUDIENCE_ALL = 'all';
    public static string $AUDIENCE_RESPONSAVEL = 'responsavel';
    public static string $AUDIENCE_ALUNO = 'aluno';
    public static string $AUDIENCE_GESTOR_ESCOLA = 'gestor_escola';

    /** @var array Lista de públicos permitidos */
    private static array $audience_list = [];

    /**
     * Inicializador estático
     */
    public static function init(): void
    {
        if (empty(self::$audience_list)) {
            self::$audience_list = [
                self::$AUDIENCE_ALL => 'Todos',
                self::$AUDIENCE_RESPONSAVEL => 'Responsáveis',
                self::$AUDIENCE_ALUNO => 'Alunos',
                self::$AUDIENCE_GESTOR_ESCOLA => 'Gestores de Escola',
            ];
        }
    }

    /**
     * Construtor
     */
    public function __construct()
    {
        self::init();

        parent::__construct(
            "news",
            ["id"],
            ["title", "body", "audience"]
        );
    }

    /**
     * Bootstrap para popular entidade com validações básicas
     * 
     * @param string $title Título da notícia
     * @param string $body Corpo/conteúdo da notícia
     * @param string $audience Público-alvo
     * @param string|null $starts_at Data de início de exibição (Y-m-d H:i:s)
     * @param string|null $ends_at Data de término de exibição (Y-m-d H:i:s)
     * @return self|null
     */
    public function bootstrap(
        int $school_id,
        string $title,
        string $body,
        string $audience,
        ?string $starts_at = null,
        ?string $ends_at = null
    ): ?self {
        self::init();

        $title = trim($title);
        $body = trim($body);
        $audience = trim($audience);

        if (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
            $this->message()->warning("O título deve ter entre 3 e 255 caracteres.");
            return null;
        }

        if (mb_strlen($body) < 10) {
            $this->message()->warning("O conteúdo da notícia deve ter pelo menos 10 caracteres.");
            return null;
        }

        if (!array_key_exists($audience, self::$audience_list)) {
            $this->message()->warning("Público-alvo inválido.");
            return null;
        }

        $this->school_id = $school_id;
        $this->title = $title;
        $this->body = $body;
        $this->audience = $audience;
        $this->starts_at = $starts_at;
        $this->ends_at = $ends_at;

        return $this;
    }

    /**
     * Validação completa de dados (para uso antes de save)
     * 
     * @param array $data Dados a validar
     * @param string $action Ação: "insert" ou "update"
     * @return string|null Mensagens de erro concatenadas ou null se válido
     */
    public static function validateData(array $data, string $action = "insert"): ?string
    {
        self::init();

        $errors = "";

        // title
        $title = trim((string)($data["title"] ?? ""));
        if (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
            $errors .= "O título deve ter entre 3 e 255 caracteres.<br>";
        }

        // body
        $body = trim((string)($data["body"] ?? ""));
        if (mb_strlen($body) < 10) {
            $errors .= "O conteúdo da notícia deve ter pelo menos 10 caracteres.<br>";
        }

        // audience
        $audience = trim((string)($data["audience"] ?? ""));
        if (!array_key_exists($audience, self::$audience_list)) {
            $errors .= "Público-alvo inválido.<br>";
        }

        // starts_at (opcional, mas se informado deve ser válido)
        if (!empty($data["starts_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d H:i:s", $data["starts_at"]);
            if (!$dt || $dt->format("Y-m-d H:i:s") !== $data["starts_at"]) {
                $errors .= "Data de início inválida (formato esperado: Y-m-d H:i:s).<br>";
            }
        }

        // ends_at (opcional, mas se informado deve ser válido)
        if (!empty($data["ends_at"])) {
            $dt = \DateTime::createFromFormat("Y-m-d H:i:s", $data["ends_at"]);
            if (!$dt || $dt->format("Y-m-d H:i:s") !== $data["ends_at"]) {
                $errors .= "Data de término inválida (formato esperado: Y-m-d H:i:s).<br>";
            }
        }

        // ends_at deve ser maior que starts_at
        if (!empty($data["starts_at"]) && !empty($data["ends_at"])) {
            if (strtotime($data["ends_at"]) <= strtotime($data["starts_at"])) {
                $errors .= "A data de término deve ser posterior à data de início.<br>";
            }
        }

        return $errors ?: null;
    }

    /**
     * Retorna lista de públicos-alvo disponíveis
     * 
     * @return array Array associativo [valor => label]
     */
    public static function getAudienceList(): array
    {
        self::init();
        return self::$audience_list;
    }

    /**
     * Busca notícias ativas para um público específico
     * 
     * @param string $audience Público-alvo
     * @param bool $fetchAll Se true, retorna array; se false, retorna o objeto Model
     * @return mixed
     */
    public function findActiveByAudience(string $audience, ModelSchool $school, bool $fetchAll = true)
    {
        $now = date("Y-m-d H:i:s");

        $terms = "(audience = :audience OR audience = :all) 
                  AND (starts_at IS NULL OR starts_at <= :now) 
                  AND (ends_at IS NULL OR ends_at >= :now)
                  AND school_id = :school_id";

        $params = "audience={$audience}&all=" . self::$AUDIENCE_ALL . "&now={$now}&school_id={$school->id}";

        $query = $this->find($terms, $params)->order("created_at DESC");

        return $fetchAll ? $query->fetch(true) : $query;
    }

    /**
     * Busca todas as notícias (incluindo expiradas)
     * 
     * @param bool $fetchAll Se true, retorna array; se false, retorna o objeto Model
     * @return mixed
     */
    public function findAll(bool $fetchAll = true)
    {
        $query = $this->find()->order("created_at DESC");
        return $fetchAll ? $query->fetch(true) : $query;
    }

    /**
     * Verifica se a notícia está ativa no momento
     * 
     * @return bool
     */
    public function isActive(): bool
    {
        if (empty($this->id)) {
            return false;
        }

        $now = time();
        $starts = !empty($this->starts_at) ? strtotime($this->starts_at) : null;
        $ends = !empty($this->ends_at) ? strtotime($this->ends_at) : null;

        if ($starts && $starts > $now) {
            return false;
        }

        if ($ends && $ends < $now) {
            return false;
        }

        return true;
    }

    /**
     * Regras de negócio + persistência
     * 
     * @return bool
     */
    public function save(): bool
    {
        // Campos obrigatórios genéricos
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: título, conteúdo e público-alvo.");
            return false;
        }

        // Validações de tamanho
        if (mb_strlen($this->title) < 3 || mb_strlen($this->title) > 255) {
            $this->message()->warning("O título deve ter entre 3 e 255 caracteres.");
            return false;
        }

        if (mb_strlen($this->body) < 10) {
            $this->message()->warning("O conteúdo da notícia deve ter pelo menos 10 caracteres.");
            return false;
        }

        // Validar audience
        self::init();
        if (!array_key_exists($this->audience, self::$audience_list)) {
            $this->message()->warning("Público-alvo inválido.");
            return false;
        }

        // Validar datas se informadas
        if (!empty($this->starts_at)) {
            $dt = \DateTime::createFromFormat("Y-m-d H:i:s", $this->starts_at);
            if (!$dt || $dt->format("Y-m-d H:i:s") !== $this->starts_at) {
                $this->message()->warning("Data de início inválida.");
                return false;
            }
        }

        if (!empty($this->ends_at)) {
            $dt = \DateTime::createFromFormat("Y-m-d H:i:s", $this->ends_at);
            if (!$dt || $dt->format("Y-m-d H:i:s") !== $this->ends_at) {
                $this->message()->warning("Data de término inválida.");
                return false;
            }
        }

        // ends_at deve ser maior que starts_at
        if (!empty($this->starts_at) && !empty($this->ends_at)) {
            if (strtotime($this->ends_at) <= strtotime($this->starts_at)) {
                $this->message()->warning("A data de término deve ser posterior à data de início.");
                return false;
            }
        }

        return parent::save();
    }
}