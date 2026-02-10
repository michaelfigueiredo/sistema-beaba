<?php

declare(strict_types=1);

namespace Source\Services\Reports\DTO;

/**
 * Result do relatório BNCC
 */
final class GenerateBNCCResult
{
    public function __construct(
        public readonly string $fileUrl,
        public readonly string $message
    ) {
    }
}
