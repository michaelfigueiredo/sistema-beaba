<?php

declare(strict_types=1);

namespace Source\Services\Tests\DTO;

/**
 * Resultado da submissão de um teste de absorção
 */
final readonly class SubmitTestResult
{
    /**
     * @param int    $attemptId      ID da tentativa criada
     * @param int    $score           Pontuação obtida (peso total correto)
     * @param int    $totalWeight     Peso total do teste
     * @param float  $percentage      Porcentagem de acerto
     * @param bool   $passed          Aprovado (>= 70%)
     * @param int    $earnedDs        Dindinhos ganhos
     * @param int    $walletBalance   Saldo atual da carteira
     * @param array  $feedback        Feedback detalhado por questão
     */
    public function __construct(
        public int $attemptId,
        public int $score,
        public int $totalWeight,
        public float $percentage,
        public bool $passed,
        public int $earnedDs,
        public int $walletBalance,
        public array $feedback
    ) {
    }
}
