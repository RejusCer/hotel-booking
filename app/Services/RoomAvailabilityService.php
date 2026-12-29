<?php

namespace App\Services;

use App\Enums\RoomStatus;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class RoomAvailabilityService
{
    public function availableRooms(Stay $stay): Builder
    {
        $stay->ensureArrivalIsCurrent();

        return Room::with('roomType')
            ->where('status', RoomStatus::Active)
            ->whereHas('roomType', fn (Builder $types) => $types->where('is_active', true)->where('capacity', '>=', $stay->guests))
            ->whereDoesntHave('reservations', fn (Builder $reservations) => $reservations->overlapping($stay->checkIn, $stay->checkOut))
            ->orderBy('number');
    }

    public function lockAvailableRoom(int $roomId, Stay $stay): Room
    {
        // The room serializes writers even when it has no reservations yet.
        $room = Room::lockForUpdate()->findOrFail($roomId);
        $type = $room->roomType()->sharedLock()->firstOrFail();
        $room->setRelation('roomType', $type);

        if ($room->status !== RoomStatus::Active || ! $type->is_active) {
            throw ValidationException::withMessages(['room_id' => 'This room is unavailable.']);
        }

        if ($stay->guests > $type->capacity) {
            throw ValidationException::withMessages(['guests' => 'The guest count exceeds the room capacity.']);
        }

        if ($room->reservations()->overlapping($stay->checkIn, $stay->checkOut)->lockForUpdate()->first()) {
            throw ValidationException::withMessages(['room_id' => 'This room is already booked for these dates.']);
        }

        // A request may have waited for a lock across local midnight.
        $stay->ensureArrivalIsCurrent();

        return $room;
    }
}
