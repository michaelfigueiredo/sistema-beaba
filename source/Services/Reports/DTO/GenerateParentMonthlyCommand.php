<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

/**
 * Command para geração de relatórios mensais aos pais
 */
final class GenerateParentMonthlyCommand
{
    public function __construct(
        public string $month, // formato YYYY-MM
        public ?int $schoolId = null
    ) {
    }
}
