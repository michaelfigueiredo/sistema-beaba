<?php

declare(strict_types=1);

namespace Source\Services\School\DTO;

/**
 * Result DTO para GrantIACredits
 */
final class GrantIACreditsResult
{
    /**
     * @param array<int,array{studentId:int,reason:string}> $failures
     */
    public function __construct(
        public int $processed,
        public array $failures,
        public string $message
    ) {}
}
