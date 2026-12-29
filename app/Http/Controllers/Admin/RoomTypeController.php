<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomTypeRequest;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(): View
    {
        return view('admin.room-types.index', [
            'types' => RoomType::withCount('rooms')->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.room-types.form', ['type' => new RoomType]);
    }

    public function store(RoomTypeRequest $request): RedirectResponse
    {
        RoomType::create($request->attributesForStorage());

        return to_route('admin.room-types.index')->with('status', 'Room type added.');
    }

    public function edit(RoomType $roomType): View
    {
        return view('admin.room-types.form', ['type' => $roomType]);
    }

    public function update(RoomTypeRequest $request, RoomType $roomType): RedirectResponse
    {
        $roomType->update($request->attributesForStorage());

        return to_route('admin.room-types.index')->with('status', 'Room type updated.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        return DB::transaction(function () use ($roomType) {
            $type = RoomType::lockForUpdate()->findOrFail($roomType->id);
            if ($type->rooms()->exists()) {
                return back()->withErrors(['type' => 'Reassign or remove the rooms in this type before deleting it.']);
            }

            $type->delete();

            return to_route('admin.room-types.index')->with('status', 'Room type deleted.');
        });
    }
}
