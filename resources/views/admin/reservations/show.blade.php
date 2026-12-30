<x-admin-layout :title="'Reservation #'.$reservation->id">
    <x-slot:actions><a class="underline" href="{{ route('admin.reservations.index') }}">All reservations</a></x-slot:actions>
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
        <p class="min-w-0 wrap-anywhere">
            @if($reservation->user->role === App\Enums\UserRole::Customer)
                <a class="font-semibold underline" href="{{ route('admin.customers.show', $reservation->user) }}">{{ $reservation->user->name }}</a>
            @else
                {{ $reservation->user->name }}
            @endif
            · {{ $reservation->user->email }}
        </p>
        <strong class="rounded-full bg-stone-200 px-4 py-2">{{ Str::headline($reservation->status->value) }}</strong>
    </div>
    <x-stay-summary :room="$reservation->room" :arrival="$reservation->check_in" :departure="$reservation->check_out"
        :guests="$reservation->guests" :rate="$reservation->price_per_night_cents" :total="$reservation->total_price_cents" :currency="$reservation->currency" />
    <div class="my-5 flex flex-wrap gap-5">
        @foreach(['Checked in' => $reservation->checked_in_at, 'Checked out' => $reservation->checked_out_at, 'Cancelled' => $reservation->cancelled_at] as $label => $time)
            @if($time)
                <p>{{ $label }} · {{ $time->timezone(config('hotel.timezone'))->format('j M Y, H:i T') }}</p>
            @endif
        @endforeach
    </div>
    <div class="flex flex-wrap items-start gap-5">
        @if($reservation->canCheckIn())
            <form method="post" action="{{ route('admin.reservations.check-in', $reservation) }}">
                @csrf
                @method('PATCH')
                <x-button>Check in</x-button>
            </form>
        @endif
        @if($reservation->status === App\Enums\ReservationStatus::CheckedIn)
            <details>
                <summary class="cursor-pointer font-semibold underline">Check out</summary>
                <p class="my-4">Checkout releases this room immediately. The confirmed price stays the same.</p>
                <form method="post" action="{{ route('admin.reservations.check-out', $reservation) }}">
                    @csrf
                    @method('PATCH')
                    <x-button>Confirm checkout</x-button>
                </form>
            </details>
        @endif
        @if($reservation->canBeCancelled())
            <details class="py-3">
                <summary class="cursor-pointer font-semibold text-red-800 underline">Cancel reservation</summary>
                <form class="mt-4" method="post" action="{{ route('admin.reservations.cancel', $reservation) }}">
                    @csrf
                    @method('PATCH')
                    <button class="cursor-pointer rounded-lg bg-red-800 px-5 py-3 text-white">Confirm cancellation</button>
                </form>
            </details>
        @endif
    </div>
</x-admin-layout>
