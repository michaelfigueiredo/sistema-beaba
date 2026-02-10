<?php

declare(strict_types=1);

namespace Source\Services\IA\DTO;

/**
 * Command DTO para ApproveForRewards
 */
final class ApproveForRewardsCommand
{
    public function __construct(
        public int $interactionId,
        public int $reviewerId
    ) {}
}
