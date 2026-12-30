<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', Rule::enum(RoomStatus::class)]]);

        return view('admin.rooms.index', [
            'rooms' => Room::with('roomType')
                ->withExists(['reservations as has_stays' => fn ($query) => $query->currentOrUpcoming()])
                ->when($request->status, fn ($query, $status) => $query->where('status', $status))
                ->orderBy('number')->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Room);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Room added.');
    }

    public function edit(Room $room): View
    {
        return $this->form($room);
    }

    private function form(Room $room): View
    {
        return view('admin.rooms.form', [
            'room' => $room,
            'blockingStays' => $room->exists
                ? $room->reservations()->currentOrUpcoming()->orderBy('check_in')->get()
                : collect(),
            'types' => RoomType::orderBy('name')->get(),
        ]);
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        DB::transaction(function () use ($room, $request) {
            $current = Room::lockForUpdate()->findOrFail($room->id);
            $current->fill($request->validated());
            if (($current->isDirty('room_type_id') || $current->status === RoomStatus::Maintenance)
                && $current->reservations()->currentOrUpcoming()->exists()) {
                throw ValidationException::withMessages(['room' => 'This room has current or upcoming reservations.']);
            }
            $current->save();
        }, 3);

        return to_route('admin.rooms.index')->with('status', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        DB::transaction(function () use ($room) {
            $current = Room::lockForUpdate()->findOrFail($room->id);
            if ($current->reservations()->exists()) {
                throw ValidationException::withMessages(['room' => 'Rooms with reservation history cannot be deleted.']);
            }
            $current->delete();
        });

        return to_route('admin.rooms.index')->with('status', 'Room deleted.');
    }
}
