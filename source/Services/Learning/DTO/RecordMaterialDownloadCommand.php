<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

/**
 * Command DTO para registrar download de material da aula
 */
final class RecordMaterialDownloadCommand
{
    public function __construct(
        public readonly int $lessonId,
        public readonly int $studentId
    ) {}
}
