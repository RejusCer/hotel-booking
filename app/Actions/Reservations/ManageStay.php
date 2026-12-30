<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManageStay
{
    public function checkIn(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            $room = Room::lockForUpdate()->findOrFail($reservation->room_id);
            $current = $room->reservations()->lockForUpdate()->findOrFail($reservation->id);

            if (! $current->canCheckIn()) {
                throw ValidationException::withMessages(['reservation' => 'Check-in requires a confirmed reservation within the scheduled stay.']);
            }

            if ($room->status !== RoomStatus::Active || $room->reservations()->where('status', ReservationStatus::CheckedIn)->exists()) {
                throw ValidationException::withMessages(['room' => 'This room is occupied or under maintenance.']);
            }

            $current->status = ReservationStatus::CheckedIn;
            $current->checked_in_at = now();
            $current->save();
        }, 3);
    }

    public function checkOut(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            Room::lockForUpdate()->findOrFail($reservation->room_id);
            $current = Reservation::lockForUpdate()->findOrFail($reservation->id);

            if ($current->status !== ReservationStatus::CheckedIn) {
                throw ValidationException::withMessages(['reservation' => 'Only checked-in guests can check out.']);
            }

            $current->status = ReservationStatus::CheckedOut;
            $current->checked_out_at = now();
            $current->save();
        }, 3);
    }
}
