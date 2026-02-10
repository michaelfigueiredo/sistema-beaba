<?php
declare(strict_types=1);

namespace Source\Services\Learning\DTO;

/**
 * Result DTO para registrar download
 */
final class RecordMaterialDownloadResult
{
    public function __construct(
        public readonly bool $recorded
    ) {}
}
