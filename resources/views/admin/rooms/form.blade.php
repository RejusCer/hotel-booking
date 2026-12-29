<x-admin-layout :title="$room->exists ? 'Edit room' : 'Add room'">
    @if($types->isEmpty())
        <a class="underline" href="{{ route('admin.room-types.create') }}">Create a room type first</a>
    @else
        <form method="post" class="inventory-form grid max-w-lg gap-5" action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
            @csrf
            @if($room->exists) @method('PUT') @endif
            <label>Room number
                <input required name="number" maxlength="20" value="{{ old('number', $room->number) }}">
            </label>
            <label>Room type
                <select required name="room_type_id">
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" @selected(old('room_type_id', $room->room_type_id) == $type->id)>{{ $type->name }} {{ $type->is_active ? '' : '(inactive)' }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select required name="status">
                    @foreach(App\Enums\RoomStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $room->status?->value) === $status->value)>{{ ucfirst($status->value) }}</option>
                    @endforeach
                </select>
            </label>
            <x-button>Save room</x-button>
            <a class="text-center underline" href="{{ route('admin.rooms.index') }}">Cancel</a>
        </form>
    @endif
</x-admin-layout>
