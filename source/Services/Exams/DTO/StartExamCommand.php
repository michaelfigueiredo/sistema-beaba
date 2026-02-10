<?php
declare(strict_types=1);

namespace Source\Services\Exams\DTO;

/**
 * Command DTO para iniciar tentativa de exame
 */
final class StartExamCommand
{
    public function __construct(
        public readonly int $examId,
        public readonly int $studentId
    ) {}
}
