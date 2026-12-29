<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case CheckedIn = 'checked_in';
    case CheckedOut = 'checked_out';

    public static function blocking(): array
    {
        return [self::Confirmed, self::CheckedIn];
    }
}
