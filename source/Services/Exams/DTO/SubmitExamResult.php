<?php
declare(strict_types=1);

namespace Source\Services\Exams\DTO;

/**
 * Result DTO para submissão de exame
 */
final class SubmitExamResult
{
    /**
     * @param int $score Pontuação obtida
     * @param bool $passed Se aluno foi aprovado
     * @param int $earnedDs DinDins ganhos (0 se não aprovado)
     * @param int $walletBalance Saldo final após crédito
     * @param array $feedback Feedback detalhado das respostas
     */
    public function __construct(
        public readonly int $score,
        public readonly bool $passed,
        public readonly int $earnedDs,
        public readonly int $walletBalance,
        public readonly array $feedback
    ) {}
}
