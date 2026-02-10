<?php

declare(strict_types=1);

namespace Source\Services\System\DTO;

/**
 * Command DTO para NotifyUpcomingRenewals
 */
final class NotifyUpcomingRenewalsCommand
{
    public function __construct(
        public int $horizonDays
    ) {
    }
}
