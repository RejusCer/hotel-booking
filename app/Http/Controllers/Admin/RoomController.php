<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('admin.rooms.index', [
            'rooms' => Room::with('roomType')->orderBy('number')->paginate(20),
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
