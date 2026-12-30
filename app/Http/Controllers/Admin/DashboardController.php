<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today(config('hotel.timezone'));
        $arrivals = Reservation::where('status', ReservationStatus::Confirmed)
            ->where('check_in', '<=', $today->toDateString())->where('check_out', '>', $today->toDateString());
        $inHouse = Reservation::where('status', ReservationStatus::CheckedIn);
        $departures = (clone $inHouse)->where('check_out', '<=', $today->toDateString());

        return view('admin', [
            'today' => $today,
            'active' => Room::where('status', RoomStatus::Active)->count(),
            'maintenance' => Room::where('status', RoomStatus::Maintenance)->count(),
            'occupied' => $inHouse->distinct()->count('room_id'),
            'arrivals' => $arrivals->with(['user', 'room'])->orderBy('check_in')->orderBy('id')->get(),
            'departures' => $departures->with(['user', 'room'])->orderBy('check_out')->orderBy('id')->get(),
        ]);
    }
}
