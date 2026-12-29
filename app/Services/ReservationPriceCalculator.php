<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;

class ReservationPriceCalculator
{
    public function total(Stay $stay, int $nightlyCents): int
    {
        // Count calendar nights even when a daylight saving transition changes the length of a day.
        $utc = new DateTimeZone('UTC');
        $arrival = new DateTimeImmutable($stay->checkIn, $utc);
        $departure = new DateTimeImmutable($stay->checkOut, $utc);

        return $arrival->diff($departure)->days * $nightlyCents;
    }
}
