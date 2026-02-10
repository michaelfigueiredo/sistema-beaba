<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

/**
 * Resultado da geração de relatórios mensais
 */
final class GenerateParentMonthlyResult
{
    public function __construct(
        public bool $success,
        public int $generated,
        public int $sent,
        public string $message
    ) {
    }
}
