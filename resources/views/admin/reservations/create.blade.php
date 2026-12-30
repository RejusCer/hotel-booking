<x-admin-layout title="New reservation">
    <p class="mb-5 wrap-anywhere">Booking for <a class="font-semibold underline" href="{{ route('admin.customers.show', $customer) }}">{{ $customer->name }}</a> · {{ $customer->email }}</p>
    <x-stay-search :action="route('admin.reservations.create', $customer)" :stay="$stay" />
    @if($stay)
        <h2 class="stay-heading mt-8 mb-4 text-3xl">Available rooms</h2>
        <p class="mb-4">{{ $stay->checkIn }} – {{ $stay->checkOut }} · {{ $stay->guests }} {{ Str::plural('guest', $stay->guests) }}</p>
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse($rooms as $room)
                <form method="post" class="stay-panel grid gap-4 wrap-anywhere" action="{{ route('admin.reservations.store', $customer) }}">
                    @csrf
                    @foreach($stay->parameters() as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <input type="hidden" name="reviewed_rate" value="{{ $room->roomType->price_per_night_cents }}">
                    <strong>Room {{ $room->number }} · {{ $room->roomType->name }}</strong>
                    <p><x-money :cents="$room->roomType->price_per_night_cents" /> per night · <x-money :cents="$totals[$room->id]" /> total</p>
                    <x-button>Confirm room {{ $room->number }}</x-button>
                </form>
            @empty
                <p>No rooms match these dates and guest count.</p>
            @endforelse
        </div>
    @endif
</x-admin-layout>
