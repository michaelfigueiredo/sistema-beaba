<?php

declare(strict_types=1);

namespace Source\Services\Ranking\DTO;

use DateTimeInterface;

/**
 * Command para BuildSnapshot
 */
final class BuildSnapshotCommand
{
    public function __construct(
        public readonly string $scope,
        public readonly string|DateTimeInterface $period,
        public readonly ?int $schoolId = null,
        public readonly ?int $classroomId = null
    ) {}
}
