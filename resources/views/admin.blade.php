<x-admin-layout title="Administration">
    <div class="grid gap-5 sm:grid-cols-2">
        <a href="{{ route('admin.rooms.index') }}" class="rounded-xl border border-stone-200 bg-white p-7 hover:border-teal-700">
            <h2 class="mb-2 text-2xl font-semibold">Rooms →</h2>
            <p>Assign room numbers, change types and manage maintenance.</p>
        </a>
        <a href="{{ route('admin.room-types.index') }}" class="rounded-xl border border-stone-200 bg-white p-7 hover:border-teal-700">
            <h2 class="mb-2 text-2xl font-semibold">Room types →</h2>
            <p>Set guest capacity, descriptions and nightly rates.</p>
        </a>
    </div>
</x-admin-layout>
