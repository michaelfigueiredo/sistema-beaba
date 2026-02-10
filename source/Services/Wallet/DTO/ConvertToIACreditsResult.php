<?php
declare(strict_types=1);

namespace Source\Services\Wallet\DTO;

/**
 * Resultado da conversão de DinDins em créditos IA
 */
final class ConvertToIACreditsResult
{
    public function __construct(
        public bool $success,
        public int $creditsAdded,
        public float $walletBalance,
        public int $iaBalance,
        public string $message
    ) {}
}
