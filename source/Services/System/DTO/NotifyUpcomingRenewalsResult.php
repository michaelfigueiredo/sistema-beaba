<?php

declare(strict_types=1);

namespace Source\Services\System\DTO;

/**
 * Result DTO para NotifyUpcomingRenewals
 */
final class NotifyUpcomingRenewalsResult
{
    public function __construct(
        public int $notified
    ) {
    }
}
