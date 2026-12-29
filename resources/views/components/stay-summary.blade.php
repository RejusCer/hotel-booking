@props(['room', 'arrival', 'departure', 'guests', 'rate', 'total', 'currency' => config('hotel.currency')])
<div class="stay-panel grid items-center gap-8 md:grid-cols-2">
    <div class="min-w-0">
        <div class="overflow-hidden rounded-xl"><x-room-art :type="$room->roomType" /></div>
        <h2 class="stay-heading mt-5 text-3xl wrap-anywhere">{{ $room->roomType->name }}</h2>
        <p class="mt-1 wrap-anywhere">Room {{ $room->number }}</p>
    </div>
    <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-4 text-stone-700 [&>dd]:text-right [&>dd]:font-semibold">
        <dt>Check-in</dt><dd>{{ $arrival->format('D, j M Y') }}</dd>
        <dt>Check-out</dt><dd>{{ $departure->format('D, j M Y') }}</dd>
        <dt>Guests</dt><dd>{{ $guests }}</dd>
        <dt>Nights</dt><dd>{{ $arrival->diff($departure)->days }}</dd>
        <dt>Nightly rate</dt><dd><x-money :cents="$rate" :currency="$currency" /></dd>
        <dt class="border-t border-stone-200 pt-4 text-lg">Total</dt>
        <dd class="border-t border-stone-200 pt-4 text-xl text-[#183d39] wrap-anywhere"><x-money :cents="$total" :currency="$currency" /></dd>
    </dl>
</div>
