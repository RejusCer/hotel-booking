<x-guest-layout title="Review your stay">
    <div class="mx-auto max-w-4xl">
        <a class="underline" href="{{ route('rooms.show', [$room->roomType] + $stay->parameters()) }}">← Change room or dates</a>
        <h1 class="stay-heading my-7 text-4xl sm:text-5xl">Review your stay</h1>
        <x-stay-summary :room="$room" :arrival="new DateTimeImmutable($stay->checkIn)" :departure="new DateTimeImmutable($stay->checkOut)"
            :guests="$stay->guests" :rate="$room->roomType->price_per_night_cents" :total="$total" />
        <form class="mt-6 flex flex-wrap items-center justify-between gap-5" method="post" action="{{ route('reservations.store') }}">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">
            <input type="hidden" name="reviewed_rate" value="{{ $room->roomType->price_per_night_cents }}">
            @foreach($stay->parameters() as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <p class="max-w-md text-sm text-stone-600">You can cancel through your arrival date until you check in. No payment is taken here.</p>
            <div><x-button>Confirm reservation</x-button></div>
        </form>
    </div>
</x-guest-layout>
