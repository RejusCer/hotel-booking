<x-guest-layout :title="'Reservation #'.$reservation->id">
    <div class="mx-auto max-w-4xl">
        <a class="underline" href="{{ route('reservations.index') }}">← My reservations</a>
        <div class="my-7 flex flex-wrap items-center gap-4">
            <h1 class="stay-heading text-4xl sm:text-5xl">Reservation #{{ $reservation->id }}</h1>
            <span class="rounded-full bg-stone-200 px-4 py-2 text-sm font-semibold">{{ Str::headline($reservation->status->value) }}</span>
        </div>
        <x-stay-summary :room="$reservation->room" :arrival="$reservation->check_in" :departure="$reservation->check_out"
            :guests="$reservation->guests" :rate="$reservation->price_per_night_cents" :total="$reservation->total_price_cents" :currency="$reservation->currency" />
        @if($reservation->canBeCancelled())
            <details class="mt-6">
                <summary class="cursor-pointer font-semibold text-red-800 underline">Cancel reservation</summary>
                <form method="post" class="mt-4" action="{{ route('reservations.cancel', $reservation) }}">
                    @csrf
                    @method('PATCH')
                    <p class="mb-4">This will release your room immediately. You cannot undo this cancellation.</p>
                    <button class="cursor-pointer rounded-lg bg-red-800 px-5 py-3 font-semibold text-white">Confirm cancellation</button>
                </form>
            </details>
        @endif
    </div>
</x-guest-layout>
