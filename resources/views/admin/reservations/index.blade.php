<x-admin-layout title="Reservations">
    <x-slot:actions><a class="stay-link" href="{{ route('admin.customers.index') }}">+ New reservation</a></x-slot:actions>
    <form class="inventory-form mb-6 grid items-end gap-4 md:grid-cols-[2fr_1fr_1fr_auto_auto]" method="get">
        <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Name, email, room or ID"></label>
        <label>Status
            <select name="status">
                <option value="">All statuses</option>
                @foreach(App\Enums\ReservationStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ Str::headline($status->value) }}</option>
                @endforeach
            </select>
        </label>
        <label>Night of<input type="date" name="date" value="{{ request('date') }}"></label>
        <button class="stay-link cursor-pointer">Search</button>
        <a class="py-3 underline" href="{{ route('admin.reservations.index') }}">Clear</a>
    </form>
    <x-admin-reservations :reservations="$reservations" />
    <div class="mt-5">{{ $reservations->links() }}</div>
</x-admin-layout>
