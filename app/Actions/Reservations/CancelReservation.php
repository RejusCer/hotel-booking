<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CancelReservation
{
    public function handle(User $actor, Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($actor, $reservation) {
            Room::lockForUpdate()->findOrFail($reservation->room_id);
            $current = Reservation::lockForUpdate()->findOrFail($reservation->id);
            Gate::forUser($actor)->authorize('cancel', $current);

            if ($current->status !== ReservationStatus::Confirmed
                || $current->check_in->toDateString() < today(config('hotel.timezone'))->toDateString()) {
                throw ValidationException::withMessages(['reservation' => 'Only confirmed stays that have not started can be cancelled.']);
            }

            $current->status = ReservationStatus::Cancelled;
            $current->cancelled_at = now();
            $current->save();

            return $current;
        }, 3);
    }
}
