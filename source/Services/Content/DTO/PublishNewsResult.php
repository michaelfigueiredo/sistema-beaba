<?php

declare(strict_types=1);

namespace Source\Services\Content\DTO;

/**
 * Result DTO para PublishNews
 */
final class PublishNewsResult
{
    public function __construct(
        public bool $success,
        public int $newsId,
        public int $notified,
        public string $message
    ) {}
}
