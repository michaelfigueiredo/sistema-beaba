<?php
declare(strict_types=1);

namespace Source\Services\Wallet\DTO;

/**
 * Command para conversão de DinDins em créditos IA
 */
final class ConvertToIACreditsCommand
{
    public function __construct(
        public int $studentId,
        public int $amountDs
    ) {}
}
