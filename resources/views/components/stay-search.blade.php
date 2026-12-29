@props(['stay', 'action', 'defaultGuests' => 2])
@php
    $today = today(config('hotel.timezone'))->toDateString();
    $arrival = old('check_in', $stay?->checkIn);
    $departure = old('check_out', $stay?->checkOut);
    $guests = old('guests', $stay?->guests ?? $defaultGuests);
@endphp
<form method="get" action="{{ $action }}" class="stay-panel grid grid-cols-1 min-[370px]:grid-cols-2 items-end gap-4 shadow-lg shadow-teal-950/5 md:grid-cols-[1fr_1fr_.7fr_auto]">
    @foreach(['check_in' => 'Check-in', 'check_out' => 'Check-out'] as $name => $label)
        @php($date = $name === 'check_in' ? $arrival : $departure)
        <label class="min-w-0 text-sm font-semibold">{{ $label }}
            <input required name="{{ $name }}" type="date" min="{{ $today }}" value="{{ is_string($date) ? $date : '' }}"
                class="mt-2 block h-12 w-full min-w-0 rounded-lg border border-stone-300 bg-white px-2 text-base font-normal sm:px-4">
        </label>
    @endforeach
    <label class="text-sm font-semibold">Guests
        <input required name="guests" type="number" min="1" max="65535" value="{{ is_numeric($guests) ? $guests : 2 }}"
            class="mt-2 block h-12 w-full rounded-lg border border-stone-300 px-4 text-base font-normal">
    </label>
    <button class="stay-link h-12 cursor-pointer gap-2 px-2 text-sm sm:px-5 sm:text-base">
        <svg class="hidden size-5 lg:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
        Check availability
    </button>
</form>
