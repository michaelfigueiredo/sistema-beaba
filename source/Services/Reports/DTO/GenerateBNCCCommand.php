<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

use DateTimeInterface;

/**
 * Command para gerar relatório BNCC
 */
final class GenerateBNCCCommand
{
    public function __construct(
        public readonly int $schoolId,
        public readonly DateTimeInterface $dateFrom,
        public readonly DateTimeInterface $dateTo
    ) {
    }
}
