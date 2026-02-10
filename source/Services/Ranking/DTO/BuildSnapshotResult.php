<?php

declare(strict_types=1);

namespace Source\Services\Ranking\DTO;

/**
 * Result para BuildSnapshot
 */
final class BuildSnapshotResult
{
    public function __construct(
        public readonly int $snapshotId,
        public readonly int $count,
        public readonly string $message
    ) {}
}
