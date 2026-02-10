<?php

declare(strict_types=1);

namespace Source\Services\School\DTO;

/**
 * Command DTO para GrantIACredits
 */
final class GrantIACreditsCommand
{
    /**
     * @param array<int,array{studentId:int,credits:int}> $items
     */
    public function __construct(
        public int $schoolId,
        public array $items
    ) {}
}
