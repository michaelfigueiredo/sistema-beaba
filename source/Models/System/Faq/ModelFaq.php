<?php

namespace Source\Models\System\Faq;

use Source\Core\Model;

/**
 * Class ModelFaq
 * Gerencia registros da tabela `faqs`
 *
 * Tabela: faqs
 * PK: id (BIGINT UNSIGNED AI)
 */
class ModelFaq extends Model
{
    /** Públicos possíveis */
    public const AUDIENCE_RESPONSAVEL = "responsavel";
    public const AUDIENCE_ALUNO       = "aluno";

    /** Lista legível */
    private static array $audiences = [
        self::AUDIENCE_RESPONSAVEL => "Responsável",
        self::AUDIENCE_ALUNO       => "Aluno",
    ];

    public function __construct()
    {
        parent::__construct("faqs", ["id"], ["audience", "question", "answer"]);
    }

    /**
     * Preenche dados principais do FAQ
     */
    public function bootstrap(string $audience, string $question, string $answer): ?self
    {
        if (!array_key_exists($audience, self::$audiences)) {
            $this->message()->warning("Público do FAQ inválido.");
            return null;
        }

        if (trim($question) === "" || trim($answer) === "") {
            $this->message()->warning("Pergunta e resposta não podem ser vazias.");
            return null;
        }

        $this->audience = $audience;
        $this->question = trim($question);
        $this->answer   = trim($answer);

        return $this;
    }

    /**
     * Lista FAQs por público
     */
    public function findByAudience(string $audience, string $columns = "*"): ?array
    {
        if (!array_key_exists($audience, self::$audiences)) {
            return null;
        }

        return $this->find("audience = :audience", "audience={$audience}", $columns)
            ->order("created_at DESC")
            ->fetch(true);
    }

    /**
     * Lista de públicos disponíveis
     */
    public static function getAudiences(): array
    {
        return self::$audiences;
    }

    /**
     * Persistência com validações adicionais
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Público, pergunta e resposta são obrigatórios.");
            return false;
        }

        if (!array_key_exists($this->audience, self::$audiences)) {
            $this->message()->warning("Público inválido para FAQ.");
            return false;
        }

        if (trim($this->question) === "" || trim($this->answer) === "") {
            $this->message()->warning("Pergunta e resposta não podem ser vazias.");
            return false;
        }

        return parent::save();
    }
}
