<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationPriceCalculator;
use App\Services\RoomAvailabilityService;
use App\Services\Stay;
use Illuminate\Support\Facades\DB;

class CreateReservation
{
    public function __construct(
        private RoomAvailabilityService $availability,
        private ReservationPriceCalculator $prices,
    ) {}

    public function handle(User $customer, int $roomId, Stay $stay): Reservation
    {
        return DB::transaction(function () use ($customer, $roomId, $stay) {
            $room = $this->availability->lockAvailableRoom($roomId, $stay);
            $rate = $room->roomType->price_per_night_cents;

            $reservation = new Reservation;
            $reservation->user()->associate($customer);
            $reservation->room()->associate($room);
            $reservation->check_in = $stay->checkIn;
            $reservation->check_out = $stay->checkOut;
            $reservation->guests = $stay->guests;
            $reservation->status = ReservationStatus::Confirmed;
            $reservation->price_per_night_cents = $rate;
            $reservation->total_price_cents = $this->prices->total($stay, $rate);
            $reservation->currency = config('hotel.currency');
            $reservation->save();

            return $reservation;
        }, 3);
    }
}
