<?php

namespace App\Enums;

enum EventStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Published = 'published';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __("enums.event_status.{$this->value}");
    }

    /**
     * Yayın geri alınamaz: kayıtlı kullanıcıların gördüğü bir etkinlik ya yayında kalır ya iptal edilir.
     */
    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Draft => $next === self::Published,
            self::Published => $next === self::Cancelled,
            self::Cancelled => false,
        };
    }
}
