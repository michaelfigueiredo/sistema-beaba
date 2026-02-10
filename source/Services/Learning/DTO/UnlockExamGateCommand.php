<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

/**
 * Command DTO para verificar/liberar prova do módulo
 */
final class UnlockExamGateCommand
{
    public function __construct(
        public readonly int $moduleId,
        public readonly int $studentId
    ) {}
}
