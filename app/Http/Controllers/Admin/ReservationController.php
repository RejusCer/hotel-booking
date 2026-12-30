<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Reservations\CancelReservation;
use App\Actions\Reservations\CreateReservation;
use App\Actions\Reservations\ManageStay;
use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StayRequest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationPriceCalculator;
use App\Services\RoomAvailabilityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(ReservationStatus::class)],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $reservations = Reservation::with(['room', 'user'])
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $term = '%'.$request->q.'%';
                $query->where(function (Builder $query) use ($request, $term) {
                    $query->whereHas('user', fn ($user) => $user->whereAny(['name', 'email'], 'like', $term))
                        ->orWhereHas('room', fn ($room) => $room->where('number', 'like', $term));
                    if (ctype_digit(ltrim($request->q, '#'))) {
                        $query->orWhere('id', ltrim($request->q, '#'));
                    }
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->input('date'), fn ($query, $date) => $query->where('check_in', '<=', $date)->where('check_out', '>', $date))
            ->orderByDesc('check_in')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation): View
    {
        return view('admin.reservations.show', ['reservation' => $reservation->load(['user', 'room.roomType'])]);
    }

    public function create(StayRequest $request, User $customer, RoomAvailabilityService $availability, ReservationPriceCalculator $prices): View
    {
        abort_unless($customer->role === UserRole::Customer, 404);
        $stay = $request->validated() ? $request->stay() : null;
        $rooms = $stay ? $availability->availableRooms($stay)->get() : collect();
        $totals = $rooms->mapWithKeys(fn ($room) => [$room->id => $prices->total($stay, $room->roomType->price_per_night_cents)]);

        return view('admin.reservations.create', compact('customer', 'stay', 'rooms', 'totals'));
    }

    public function store(StayRequest $request, User $customer, CreateReservation $create): RedirectResponse
    {
        abort_unless($customer->role === UserRole::Customer, 404);
        $reservation = $create->handle($customer, $request->integer('room_id'), $request->stay(), $request->integer('reviewed_rate'));

        return to_route('admin.reservations.show', $reservation)->with('status', 'Reservation confirmed.');
    }

    public function checkIn(Reservation $reservation, ManageStay $stay): RedirectResponse
    {
        $stay->checkIn($reservation);

        return to_route('admin.reservations.show', $reservation)->with('status', 'Guest checked in.');
    }

    public function checkOut(Reservation $reservation, ManageStay $stay): RedirectResponse
    {
        $stay->checkOut($reservation);

        return to_route('admin.reservations.show', $reservation)->with('status', 'Guest checked out.');
    }

    public function cancel(Request $request, Reservation $reservation, CancelReservation $cancel): RedirectResponse
    {
        $cancel->handle($request->user(), $reservation);

        return to_route('admin.reservations.show', $reservation)->with('status', 'Reservation cancelled.');
    }
}
