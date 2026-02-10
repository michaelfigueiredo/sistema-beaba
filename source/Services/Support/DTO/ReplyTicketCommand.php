<?php

declare(strict_types=1);

namespace Source\Services\Support\DTO;

/**
 * Command DTO para responder chamado
 */
final class ReplyTicketCommand
{
    public function __construct(
        public int $ticketId,
        public int $authorId,
        public string $message,
        public ?string $status = null
    ) {}
}
