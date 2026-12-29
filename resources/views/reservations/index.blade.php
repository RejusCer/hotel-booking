<x-guest-layout title="My reservations">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <h1 class="stay-heading text-4xl sm:text-5xl">My reservations</h1>
        <a class="stay-link" href="{{ route('rooms.index') }}">Find a room</a>
    </div>
    <ul class="mb-6 grid gap-4">
        @forelse($reservations as $reservation)
            <li>
                <a class="stay-panel grid items-center gap-4 hover:border-teal-700 md:grid-cols-[1fr_1fr_auto]" href="{{ route('reservations.show', $reservation) }}">
                    <div class="min-w-0 wrap-anywhere">
                        <h2 class="stay-heading text-2xl">{{ $reservation->room->roomType->name }}</h2>
                        Room {{ $reservation->room->number }} · #{{ $reservation->id }}
                    </div>
                    <div>
                        {{ $reservation->check_in->format('j M Y') }} – {{ $reservation->check_out->format('j M Y') }}
                        <p class="text-sm text-stone-600">{{ Str::headline($reservation->status->value) }} · <x-money :cents="$reservation->total_price_cents" :currency="$reservation->currency" /></p>
                    </div>
                    <span class="font-semibold">View details →</span>
                </a>
            </li>
        @empty
            <li class="stay-panel">You have no reservations yet.</li>
        @endforelse
    </ul>
    {{ $reservations->links() }}
</x-guest-layout>
