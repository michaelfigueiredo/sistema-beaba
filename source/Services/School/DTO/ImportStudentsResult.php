<?php

declare(strict_types=1);

namespace Source\Services\School\DTO;

/**
 * Result DTO para ImportStudents
 */
final class ImportStudentsResult
{
    public function __construct(
        public int $created,
        public int $updated,
        public int $rejected,
        public string $message
    ) {}
}
