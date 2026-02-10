<?php

declare(strict_types=1);

namespace Source\Services\IA\DTO;

/**
 * Result DTO para ApproveForRewards
 */
final class ApproveForRewardsResult
{
    public function __construct(
        public bool $success,
        public int $earnedDs,
        public float $walletBalance,
        public string $message
    ) {}
}
