<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

/**
 * Result DTO para GenerateEngagement
 */
final class GenerateEngagementResult
{
    public function __construct(
        public int $rows,
        public string $message
    ) {}
}
