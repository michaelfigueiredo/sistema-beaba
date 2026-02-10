<?php

declare(strict_types=1);

namespace Source\Models\System\Tests;

use Source\Core\Model;
use Source\Models\System\Module\ModelModule;
use Source\Models\System\Student\ModelStudent;

/**
 * Classe ModelTestAttempt
 *
 * Modelo de negócio para a tabela "test_attempts".
 * Registra tentativas de resolução de testes de absorção.
 *
 * Tabela: test_attempts
 * PK: id (BIGINT UNSIGNED AI)
 * Colunas:
 *  - module_id     (BIGINT UNSIGNED) [obrigatório, FK]
 *  - student_id    (BIGINT UNSIGNED) [obrigatório, FK]
 *  - score         (INT UNSIGNED)    [padrão: 0]
 *  - total_weight  (INT UNSIGNED)    [obrigatório]
 *  - percentage    (DECIMAL(5,2))    [calculado]
 *  - passed        (TINYINT(1))      [padrão: 0]
 *  - answers       (JSON)            [obrigatório]
 *  - finished_at   (TIMESTAMP)       [nullable]
 *  - created_at    (TIMESTAMP)
 *  - updated_at    (TIMESTAMP)
 */
class ModelTestAttempt extends Model
{
    /** @var float Nota mínima para aprovação (70%) */
    public const PASSING_PERCENTAGE = 70.0;

    /**
     * Construtor
     */
    public function __construct()
    {
        parent::__construct(
            "test_attempts",
            ["id"],
            ["module_id", "student_id", "total_weight", "answers"]
        );
    }

    /**
     * Inicializa uma nova tentativa de teste.
     *
     * @param int    $moduleId
     * @param int    $studentId
     * @param int    $totalWeight
     * @param array  $answers
     * @param int    $score
     * @param float  $percentage
     * @param bool  $passed
     * @return self|null
     */
    public function bootstrap(
        int $moduleId,
        int $studentId,
        int $totalWeight,
        array $answers,
        int $score,
        float $percentage,
        bool $passed
    ): ?self {
        if ($moduleId <= 0 || $studentId <= 0 || $totalWeight <= 0) {
            $this->message()->warning("Dados inválidos para criar tentativa.");
            return null;
        }

        if (empty($answers)) {
            $this->message()->warning("Respostas não podem estar vazias.");
            return null;
        }

        $this->module_id = $moduleId;
        $this->student_id = $studentId;
        $this->total_weight = $totalWeight;
        $this->answers = json_encode($answers, JSON_UNESCAPED_UNICODE);
        $this->score = $score;
        $this->percentage = $percentage;
        $this->passed = $passed;

        return $this;
    }

    /**
     * Completa a tentativa com pontuação e status.
     * Método responsável por calcular porcentagem e determinar aprovação.
     *
     * @param int $score Pontuação obtida
     * @return bool
     */
    public function completeAttempt(int $score): bool
    {
        if (empty($this->id)) {
            $this->message()->warning("Tentativa não encontrada.");
            return false;
        }

        if (!empty($this->finished_at)) {
            $this->message()->warning("Tentativa já foi finalizada.");
            return false;
        }

        $this->score = max(0, $score);

        $totalWeight = (int)$this->total_weight;
        if ($totalWeight > 0) {
            $this->percentage = round(($this->score / $totalWeight) * 100, 2);
        } else {
            $this->percentage = 0.00;
        }

        $this->passed = ($this->percentage >= self::PASSING_PERCENTAGE) ? 1 : 0;
        $this->finished_at = date("Y-m-d H:i:s");

        return $this->save();
    }

    /**
     * Busca todas as tentativas de um estudante em um módulo.
     *
     * @param int $studentId
     * @param int $moduleId
     * @param string $colunas
     * @return array|null
     */
    public function buscarPorEstudanteModulo(
        int $studentId,
        int $moduleId,
        string $colunas = "*"
    ): ?array {
        $find = $this->find(
            "student_id = :sid AND module_id = :mid",
            "sid={$studentId}&mid={$moduleId}",
            $colunas
        )->order("created_at DESC");

        $lista = $find->fetch(true);
        return $lista ?: null;
    }

    /**
     * Busca a última tentativa de um estudante em um módulo.
     *
     * @param int $studentId
     * @param int $moduleId
     * @return self|null
     */
    public function buscarUltimaTentativa(int $studentId, int $moduleId): ?self
    {
        $attempt = $this->find(
            "student_id = :sid AND module_id = :mid",
            "sid={$studentId}&mid={$moduleId}"
        )
        ->order("created_at DESC")
        ->limit(1)
        ->fetch();

        return $attempt ?: null;
    }

    /**
     * Verifica se o estudante já passou no teste do módulo.
     *
     * @param int $studentId
     * @param int $moduleId
     * @return bool
     */
    public function estudanteAprovado(int $studentId, int $moduleId): bool
    {
        $approved = $this->find(
            "student_id = :sid AND module_id = :mid AND passed = 1",
            "sid={$studentId}&mid={$moduleId}"
        )->count();

        return $approved > 0;
    }

    /**
     * Relacionamento: retorna o módulo desta tentativa.
     *
     * @return ModelModule|null
     */
    public function module(): ?ModelModule
    {
        if (empty($this->module_id)) {
            return null;
        }

        return (new ModelModule())->findById($this->module_id);
    }

    /**
     * Relacionamento: retorna o estudante desta tentativa.
     *
     * @return ModelStudent|null
     */
    public function student(): ?ModelStudent
    {
        if (empty($this->student_id)) {
            return null;
        }

        return (new ModelStudent())->findById($this->student_id);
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

    /**
     * Sobrescreve save com validação adicional.
     *
     * @return bool
     */
    public function save(): bool
    {
        if (!$this->required()) {
            $this->message()->warning("Preencha os campos obrigatórios.");
            return false;
        }

        // Garante que answers esteja em formato JSON
        if (is_array($this->answers)) {
            $this->answers = json_encode($this->answers, JSON_UNESCAPED_UNICODE);
        }

        // Valida se o JSON é válido
        if (!empty($this->answers) && is_string($this->answers)) {
            json_decode($this->answers);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->message()->warning("Formato JSON inválido para respostas.");
                return false;
            }
        }

        return parent::save();
    }
}
