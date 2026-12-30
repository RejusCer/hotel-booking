<x-admin-layout title="Administration">
    <x-slot:actions>
        <a class="stay-link" href="{{ route('admin.customers.index') }}">+ New reservation</a>
    </x-slot:actions>
    <p class="mb-4 text-stone-600">{{ $today->format('l, j F Y') }} · {{ config('hotel.timezone') }}</p>
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <a class="rounded-xl bg-[#183d39] p-5 text-white hover:bg-teal-800" href="{{ route('admin.reservations.index', ['status' => 'checked_in']) }}">
            Occupancy
            <strong class="stay-heading my-2 block text-4xl">{{ $active ? round(100 * $occupied / $active).'%' : '—' }}</strong>
            <small>{{ $occupied }} of {{ $active }} active rooms</small>
        </a>
        @foreach(['Arrivals' => $arrivals->count(), 'Departures' => $departures->count(), 'Maintenance' => $maintenance] as $label => $count)
            <a class="rounded-xl border border-stone-200 bg-white p-5 hover:border-teal-700"
               href="{{ $label === 'Maintenance' ? route('admin.rooms.index', ['status' => 'maintenance']) : '#'.strtolower($label) }}">
                {{ $label }}<strong class="stay-heading my-2 block text-4xl">{{ $count }}</strong>
                <small>{{ $label === 'Maintenance' ? 'Out of service' : 'Due or overdue' }}</small>
            </a>
        @endforeach
    </div>
    <h2 id="arrivals" class="stay-heading mt-9 mb-4 text-3xl">Arrivals</h2>
    <x-admin-reservations :reservations="$arrivals" empty="No guests waiting to check in." />
    <h2 id="departures" class="stay-heading mt-9 mb-4 text-3xl">Departures</h2>
    <x-admin-reservations :reservations="$departures" empty="No checkouts due." />
</x-admin-layout>
