<x-guest-layout :title="$roomType->name">
    <a class="underline underline-offset-4" href="{{ route('rooms.index', $stay?->parameters() ?? []) }}">← All rooms</a>
    <div class="my-8 grid items-center gap-8 md:grid-cols-2">
        <div class="overflow-hidden rounded-2xl"><x-room-art :type="$roomType" /></div>
        <div class="min-w-0 wrap-anywhere">
            <h1 class="hotel-title text-5xl">{{ $roomType->name }}</h1>
            <p class="mt-4 text-lg">{{ $roomType->description }}</p>
            <p class="mt-5">Sleeps {{ $roomType->capacity }} · <strong><x-money :cents="$roomType->price_per_night_cents" /></strong> per night</p>
        </div>
    </div>
    <x-stay-search :default-guests="min(2, $roomType->capacity)" :stay="$stay" :action="route('rooms.show', $roomType)" />
    <section class="mt-9">
        @if($stay)
            <h2 class="stay-heading mb-5 text-3xl">Choose a room</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($rooms as $room)
                    <a class="stay-panel flex flex-wrap items-center justify-between gap-3 hover:border-teal-700" href="{{ route('reservations.create', [$room] + $stay->parameters()) }}">
                        <strong class="wrap-anywhere">Room {{ $room->number }}</strong>
                        <span>{{ auth()->check() ? 'Review stay' : 'Sign in to book' }} →</span>
                    </a>
                @empty
                    <p class="col-span-full">No rooms match this stay. Change your search or <a class="underline" href="{{ route('rooms.index', $stay->parameters()) }}">see other rooms</a>.</p>
                @endforelse
            </div>
        @else
            <p>{{ $rooms->isEmpty() ? 'This room type is currently unavailable.' : 'Choose your dates to see available room numbers.' }}</p>
        @endif
    </section>
</x-guest-layout>
