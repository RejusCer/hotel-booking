<?php

namespace Database\Factories;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Reservation> */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $arrival = today(config('hotel.timezone'))->addWeek();

        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'check_in' => $arrival->toDateString(),
            'check_out' => $arrival->addDays(2)->toDateString(),
            'guests' => 1,
            'status' => ReservationStatus::Confirmed,
            'price_per_night_cents' => 8000,
            'total_price_cents' => 16000,
            'currency' => config('hotel.currency'),
        ];
    }
}
