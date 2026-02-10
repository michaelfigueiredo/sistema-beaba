<?php

declare(strict_types=1);

namespace Source\Services\Content\DTO;

use DateTimeInterface;

/**
 * Command DTO para PublishNews
 */
final class PublishNewsCommand
{
    public function __construct(
        public string $title,
        public string $body,
        public string $audience = "all",
        public ?DateTimeInterface $startsAt = null,
        public ?DateTimeInterface $endsAt = null
    ) {}
}
