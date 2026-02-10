<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

use DateTimeInterface;

/**
 * Command DTO para GenerateEngagement
 */
final class GenerateEngagementCommand
{
    public function __construct(
        public string $period, // ex: "2025-W34" ou "2025-08"
        public DateTimeInterface $dateFrom,
        public DateTimeInterface $dateTo,
        public ?int $schoolId = null
    ) {}
}
