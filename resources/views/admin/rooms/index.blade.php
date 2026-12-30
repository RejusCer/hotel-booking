<x-admin-layout title="Rooms">
    <x-slot:actions>
        <a class="rounded-lg bg-[#183d39] px-5 py-3 font-semibold text-white hover:bg-teal-800" href="{{ route('admin.rooms.create') }}">+ Add room</a>
    </x-slot:actions>
    <nav class="mb-5 flex flex-wrap gap-5" aria-label="Room status">
        <a class="underline" href="{{ route('admin.rooms.index') }}">All rooms</a>
        @foreach(App\Enums\RoomStatus::cases() as $status)
            <a class="underline" href="{{ route('admin.rooms.index', ['status' => $status->value]) }}">{{ ucfirst($status->value) }}</a>
        @endforeach
    </nav>
    <ul class="mb-6 divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
        @forelse($rooms as $room)
            <li class="grid items-center gap-3 p-5 sm:grid-cols-[1fr_2fr_1fr_auto]">
                <strong class="break-all">Room {{ $room->number }}</strong>
                <span class="break-words">{{ $room->roomType->name }} {{ $room->roomType->is_active ? '' : '(inactive)' }}</span>
                <span @class(['text-amber-800' => $room->status === App\Enums\RoomStatus::Maintenance])>{{ ucfirst($room->status->value) }} @if($room->has_stays)<small class="block text-stone-600">Has active stays</small>@endif</span>
                <x-inventory-actions resource="rooms" :item="$room" :label="'room '.$room->number" />
            </li>
        @empty
            <li class="p-6">No rooms yet.</li>
        @endforelse
    </ul>
    {{ $rooms->links() }}
</x-admin-layout>
