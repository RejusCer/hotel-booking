<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Http\Requests\StayRequest;
use App\Models\RoomType;
use App\Services\RoomAvailabilityService;
use Illuminate\View\View;

class RoomCatalogController extends Controller
{
    public function index(StayRequest $request, RoomAvailabilityService $availability): View
    {
        $stay = $request->validated() ? $request->stay() : null;
        $types = RoomType::where('is_active', true)
            ->when($stay, fn ($query) => $query->whereIn('id', $availability->availableRooms($stay)->reorder()->select('room_type_id')))
            ->orderBy('price_per_night_cents')->orderBy('name')->get();

        return view('welcome', compact('types', 'stay'));
    }

    public function show(StayRequest $request, RoomType $roomType, RoomAvailabilityService $availability): View
    {
        abort_unless($roomType->is_active, 404);
        $stay = $request->validated() ? $request->stay() : null;
        $rooms = $stay ? $availability->availableRooms($stay)->whereBelongsTo($roomType)->get()
            : $roomType->rooms()->where('status', RoomStatus::Active)->orderBy('number')->get();

        return view('rooms.show', compact('roomType', 'stay', 'rooms'));
    }
}
