<?php

declare(strict_types=1);

namespace Source\Services\System\DTO;

/**
 * Result DTO para limpeza de registros antigos
 */
final class PruneOldStuffResult
{
    public function __construct(
        public bool $success,
        public int $removed,
        public string $message
    ) {}
}
