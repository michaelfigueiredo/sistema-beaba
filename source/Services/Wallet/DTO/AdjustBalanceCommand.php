<?php
declare(strict_types=1);

namespace Source\Services\Wallet\DTO;

/**
 * Command para ajuste administrativo de saldo
 */
final class AdjustBalanceCommand
{
    public function __construct(
        public int $studentId,
        public float $deltaDs,
        public string $reason
    ) {}
}
