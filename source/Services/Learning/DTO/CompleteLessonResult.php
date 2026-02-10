<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

use DateTimeInterface;

/**
 * Result DTO para conclusão de aula
 */
final class CompleteLessonResult
{
    public function __construct(
        public readonly bool $success,
        public readonly int $earnedDs,
        public readonly float $walletBalance,
        public readonly int $moduleProgress,
        public readonly ?DateTimeInterface $forecastEndAt,
        public readonly string $message
    ) {}
}
