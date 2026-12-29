<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->user_id || $user->role === UserRole::Administrator;
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        return $this->view($user, $reservation);
    }
}
