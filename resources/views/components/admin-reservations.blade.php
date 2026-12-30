@props(['reservations', 'empty' => 'No reservations found.'])
<ul class="divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
    @forelse($reservations as $booking)
        <li>
            <a class="grid items-center gap-2 rounded-xl p-5 hover:bg-teal-50 md:grid-cols-[1.2fr_1.2fr_1fr_auto]" href="{{ route('admin.reservations.show', $booking) }}">
                <span class="min-w-0 wrap-anywhere"><strong>{{ $booking->user->name }}</strong><br>#{{ $booking->id }} · Room {{ $booking->room->number }}</span>
                <span>{{ $booking->check_in->format('j M Y') }} – {{ $booking->check_out->format('j M Y') }}</span>
                <span>{{ Str::headline($booking->status->value) }} · <x-money :cents="$booking->total_price_cents" :currency="$booking->currency" /></span>
                <span class="text-sm font-semibold">Details →</span>
            </a>
        </li>
    @empty
        <li class="p-5 text-stone-600">{{ $empty }}</li>
    @endforelse
</ul>
