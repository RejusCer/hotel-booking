<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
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
        $room->update($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return to_route('admin.rooms.index')->with('status', 'Room deleted.');
    }
}
