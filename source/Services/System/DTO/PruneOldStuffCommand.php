<?php

declare(strict_types=1);

namespace Source\Services\System\DTO;

/**
 * Command DTO para limpeza de registros antigos
 */
final class PruneOldStuffCommand
{
    public function __construct(
        public int $keepDays
    ) {}
}
