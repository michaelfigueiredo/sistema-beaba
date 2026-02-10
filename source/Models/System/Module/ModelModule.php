<?php

namespace Source\Models\System\Module;

use Source\Core\Model;

/**
 * Classe ModelModule
 *
 * Modelo de negócio para a tabela "modules".
 *
 * Tabela: modules
 * PK: id (BIGINT UNSIGNED AI)
 * Colunas:
 *  - track_id        (BIGINT UNSIGNED)  [obrigatório]
 *  - title           (VARCHAR 255)      [obrigatório]
 *  - bncc_objectives (LONGTEXT)         [opcional]
 *  - created_at      (TIMESTAMP)
 *  - updated_at      (TIMESTAMP)
 *  - deleted_at      (TIMESTAMP)        [soft delete, se suportado pelo Model base]
 */
class ModelModule extends Model
{
    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "modules",
            ["id"],                   // protegidos
            ["title", "ordination"]                 // obrigatórios
        );
    }

    /**
     * Inicializa a entidade com validação básica.
     *
     * @param int         $trackId
     * @param string      $title
     * @param int         $ordination
     * @param string|null $bnccObjectives
     * @return self|null
     */
    public function bootstrap(
        int $trackId,
        string $title,
        int $ordination,
        string $reward = "0",
        ?string $bnccObjectives = null
    ): ?self {

        $this->track_id = $trackId;
        $this->title = $title;
        $this->slug = str_slug($title);
        $this->ordination = $ordination;
        $this->reward = $reward;
        $this->bncc_objectives = $bnccObjectives;
        $this->status = self::$STATUS_ACTIVE;

        return $this;
    }

    /**
     * Validação centralizada para fluxo de insert/update.
     *
     * @param array  $dados
     * @param string $acao
     * @return string|null Mensagens de erro acumuladas ou null se válido
     */
    public static function validarDados(array $dados, string $acao = "insert"): ?string
    {
        $erros = "";

        // track_id
        // if (!isset($dados["track_id"]) || !is_numeric($dados["track_id"]) || (int)$dados["track_id"] <= 0) {
        //     $erros .= "Referência de trilha inválida.<br>";
        // }

        // title
        $titulo = (string)($dados["title"] ?? "");
        if (empty(trim($titulo)) || mb_strlen($titulo) > 255) {
            $erros .= "O título é obrigatório e deve ter até 255 caracteres.<br>";
        }

        // bncc_objectives (opcional)
        if (isset($dados["bncc_objectives"]) && !is_null($dados["bncc_objectives"])) {
            $texto = (string)$dados["bncc_objectives"];
            // Definindo limite prático para evitar payloads abusivos
            if (mb_strlen($texto) > 1000000) {
                $erros .= "O texto de objetivos BNCC é muito grande (máx. 1.000.000 caracteres).<br>";
            }
        }

        return $erros ?: null;
    }

    /**
     * Salvar com regras de negócio/validações.
     *
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios: Título.");
            return false;
        }

        return parent::save();
    }

    /**
     * Busca todos os módulos de uma trilha ordenados por ID.
     *
     * @param int    $trackId
     * @param string $colunas
     * @return array|null
     */
    public function findByTrack(int $trackId, string $colunas = "*"): ?array
    {
        $trackId = (int)$trackId;

        $busca = $this->find("track_id = :tid", "tid={$trackId}", $colunas)
            ->order("id ASC");

        $lista = $busca->fetch(true);
        return $lista ?: null;
    }

    /**
     * Soft delete do módulo (se suportado pelo Model base).
     *
     * @return bool
     */
    public function softDelete(): bool
    {
        if (empty($this->id)) {
            $this->message()->warning("Módulo inválido para exclusão.");
            return false;
        }

        if (property_exists($this, "deleted_at") || isset($this->deleted_at)) {
            $this->deleted_at = date("Y-m-d H:i:s");
            return $this->save();
        }

        return $this->destroy();
    }
}
