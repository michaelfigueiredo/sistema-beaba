<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

/**
 * Command DTO para concluir aula
 */
final class CompleteLessonCommand
{
    public function __construct(
        public readonly int $lessonId,
        public readonly int $studentId
    ) {}
}
