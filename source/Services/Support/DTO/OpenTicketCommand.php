<?php

declare(strict_types=1);

namespace Source\Services\Support\DTO;

/**
 * Command DTO para abrir chamado
 */
final class OpenTicketCommand
{
    public function __construct(
        public int $schoolId,
        public string $requesterRole,
        public string $subject,
        public string $message
    ) {}
}
