<?php

declare(strict_types=1);

namespace Source\Services\Support\DTO;

/**
 * Result DTO para abertura de chamado
 */
final class OpenTicketResult
{
    public function __construct(
        public bool $success,
        public int $ticketId,
        public string $message
    ) {}
}
