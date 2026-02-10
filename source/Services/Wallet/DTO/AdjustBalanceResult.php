<?php
declare(strict_types=1);

namespace Source\Services\Wallet\DTO;

/**
 * Resultado do ajuste de saldo
 */
final class AdjustBalanceResult
{
    public function __construct(
        public bool $success,
        public float $newBalance,
        public string $message
    ) {}
}
