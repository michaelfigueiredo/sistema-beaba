<?php

declare(strict_types=1);

namespace Source\Services\Support\DTO;

/**
 * Result DTO para resposta de chamado
 */
final class ReplyTicketResult
{
    public function __construct(
        public bool $success,
        public string $status,
        public string $message
    ) {}
}
