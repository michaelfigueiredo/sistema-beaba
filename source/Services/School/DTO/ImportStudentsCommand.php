<?php

declare(strict_types=1);

namespace Source\Services\School\DTO;

/**
 * Command DTO para ImportStudents
 */
final class ImportStudentsCommand
{
    /**
     * @param array<string,int> $mapping  Exemplo: ["name" => 0, "grade_year" => 1, "avatar" => 2, "classroom_name" => 3]
     */
    public function __construct(
        public int $schoolId,
        public string $filePath,
        public array $mapping
    ) {}
}
