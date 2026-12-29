<?php

namespace App\Http\Controllers;

use App\Actions\Reservations\CancelReservation;
use App\Actions\Reservations\CreateReservation;
use App\Http\Requests\StayRequest;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationPriceCalculator;
use App\Services\RoomAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        return view('reservations.index', [
            'reservations' => $request->user()->reservations()->with('room.roomType')
                ->orderByDesc('check_in')->orderByDesc('id')->paginate(10),
        ]);
    }

    public function create(StayRequest $request, Room $room, RoomAvailabilityService $availability, ReservationPriceCalculator $prices): View|RedirectResponse
    {
        $stay = $request->stay();
        $available = $availability->availableRooms($stay)->whereKey($room)->first();
        if (! $available) {
            return to_route('rooms.index', $stay->parameters())
                ->withErrors(['room_id' => 'That room is unavailable. Please choose another room.']);
        }

        return view('reservations.create', [
            'room' => $available,
            'stay' => $stay,
            'total' => $prices->total($stay, $available->roomType->price_per_night_cents),
        ]);
    }

    public function store(StayRequest $request, CreateReservation $create): RedirectResponse
    {
        $reservation = $create->handle($request->user(), $request->integer('room_id'), $request->stay(), $request->integer('reviewed_rate'));

        return to_route('reservations.show', $reservation)->with('status', 'Your reservation is confirmed.');
    }

    public function show(Reservation $reservation): View
    {
        return view('reservations.show', ['reservation' => $reservation->load('room.roomType')]);
    }

    public function cancel(Request $request, Reservation $reservation, CancelReservation $cancel): RedirectResponse
    {
        $cancel->handle($request->user(), $reservation);

        return to_route('reservations.show', $reservation)->with('status', 'Your reservation has been cancelled.');
    }
}
