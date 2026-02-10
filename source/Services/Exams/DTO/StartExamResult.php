<?php
declare(strict_types=1);

namespace Source\Services\Exams\DTO;

use DateTimeInterface;

/**
 * Result DTO para início de exame
 */
final class StartExamResult
{
    public function __construct(
        public readonly bool $allowed,
        public readonly ?int $attemptId,
        public readonly ?DateTimeInterface $startedAt,
        public readonly ?string $reason
    ) {}
}
