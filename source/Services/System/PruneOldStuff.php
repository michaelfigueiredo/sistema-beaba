<?php

declare(strict_types=1);

namespace Source\Services\System;

use Source\Services\System\DTO\PruneOldStuffCommand;
use Source\Services\System\DTO\PruneOldStuffResult;
use Source\Services\System\Exceptions\PruneOldStuffException;
use Source\Models\System\Housekeeping\ModelSystemHousekeeping;

/**
 * Service PruneOldStuff
 * Limpa registros antigos (logs, sessões, arquivos temporários, etc.)
 */
final class PruneOldStuff
{
    public function handle(PruneOldStuffCommand $command): PruneOldStuffResult
    {
        try {
            $housekeeping = new ModelSystemHousekeeping();
            $removed = $housekeeping->pruneOlderThan($command->keepDays);

            return new PruneOldStuffResult(
                success: true,
                removed: $removed,
                message: "{$removed} registros/arquivos antigos removidos."
            );
        } catch (\Throwable $e) {
            throw new PruneOldStuffException("Falha ao executar limpeza: " . $e->getMessage(), 0, $e);
        }
    }
}
