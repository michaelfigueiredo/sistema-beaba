<?php

namespace Source\Models\System\Tests;

use Source\Core\Model;

/**
 * Classe ModelTest
 *
 * Modelo de negócio para a tabela "tests".
 *
 * Tabela: tests
 * PK: id (BIGINT UNSIGNED AI)
 * Colunas:
 *  - module_id  (BIGINT UNSIGNED) [obrigatório]
 *  - question   (TEXT)            [obrigatório]
 *  - weight     (TINYINT UNSIGNED) [padrão: 1, >= 1]
 *  - answers    (JSON)            [obrigatório]
 *  - created_at (TIMESTAMP)
 *  - updated_at (TIMESTAMP)
 */
class ModelTest extends Model
{
    /** @var int Peso padrão da questão */
    public const PESO_PADRAO = 1;

    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "tests",
            ["id"],                               // protegidos
            ["module_id", "question", "answers"]  // obrigatórios
        );
    }

    /**
     * Inicializa a entidade com validação básica.
     *
     * @param int    $moduleId
     * @param string $question
     * @param array  $answers
     * @param int    $weight
     * @return self|null
     */
    public function bootstrap(
        int $moduleId,
        string $question,
        array $answers,
        int $weight = self::PESO_PADRAO
    ): ?self {
        $erros = self::validarDados([
            "module_id" => $moduleId,
            "question"  => $question,
            "answers"   => $answers,
            "weight"    => $weight
        ]);

        if (!empty($erros)) {
            $this->message()->warning($erros);
            return null;
        }

        $this->module_id = $moduleId;
        $this->question  = trim($question);
        $this->answers   = json_encode($answers, JSON_UNESCAPED_UNICODE);
        $this->weight    = max(1, (int)$weight);
        $this->slug      = str_slug($this->question);

        return $this;
    }

    /**
     * Validação centralizada dos dados de entrada.
     *
     * @param array $dados
     * @return string|null
     */
    public static function validarDados(array $dados): ?string
    {
        $erros = "";

        // module_id
        if (!isset($dados["module_id"]) || !is_numeric($dados["module_id"]) || (int)$dados["module_id"] <= 0) {
            $erros .= "Referência de módulo inválida.<br>";
        }

        // question
        $pergunta = (string)($dados["question"] ?? "");
        if (empty(trim($pergunta))) {
            $erros .= "A questão é obrigatória.<br>";
        }

        // weight
        if (isset($dados["weight"])) {
            if (!is_numeric($dados["weight"]) || (int)$dados["weight"] < 1) {
                $erros .= "O peso deve ser um número inteiro maior que 0.<br>";
            }
        }

        // answers
        if (empty($dados["answers"]) || !is_array($dados["answers"])) {
            $erros .= "As respostas devem ser um array não vazio.<br>";
        } else {
            foreach ($dados["answers"] as $resposta) {
                if (!isset($resposta["id"]) || !is_numeric($resposta["id"])) {
                    $erros .= "Cada resposta deve possuir um 'id' numérico.<br>";
                }
                if (!isset($resposta["text"]) || trim($resposta["text"]) === "") {
                    $erros .= "Cada resposta deve possuir um 'text' não vazio.<br>";
                }
                if (!array_key_exists("is_correct", $resposta)) {
                    $erros .= "Cada resposta deve indicar se é correta ('is_correct').<br>";
                }
            }
        }

        return $erros ?: null;
    }

    /**
     * Sobrescreve save com normalização.
     *
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: module_id, question e answers.");
            return false;
        }

        $this->question = trim($this->question);
        $this->weight   = max(1, (int)($this->weight ?? self::PESO_PADRAO));

        // Garante que answers esteja em formato JSON
        if (is_array($this->answers)) {
            $this->answers = json_encode($this->answers, JSON_UNESCAPED_UNICODE);
        }

        return parent::save();
    }

    /**
     * Busca todas as questões de um módulo ordenadas por id.
     *
     * @param int    $moduleId
     * @param string $colunas
     * @return array|null
     */
    public function buscarPorModulo(int $moduleId, string $colunas = "*"): ?array
    {
        $moduleId = (int)$moduleId;
        $find = $this->find("module_id = :mid", "mid={$moduleId}", $colunas)
            ->order("id ASC");

        $lista = $find->fetch(true);
        return $lista ?: null;
    }

    /**
     * Retorna as respostas decodificadas como array.
     *
     * @return array|null
     */
    public function respostasArray(): ?array
    {
        if (empty($this->answers)) {
            return null;
        }
        return json_decode($this->answers, true);
    }
}
