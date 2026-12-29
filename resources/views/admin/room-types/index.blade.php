<x-admin-layout title="Room types">
    <x-slot:actions>
        <a class="rounded-lg bg-[#183d39] px-5 py-3 font-semibold text-white hover:bg-teal-800" href="{{ route('admin.room-types.create') }}">+ Add room type</a>
    </x-slot:actions>
    <ul class="mb-6 divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
        @forelse($types as $type)
            <li class="grid items-center gap-4 p-6 sm:grid-cols-[1fr_auto_auto] sm:gap-8">
                <div class="min-w-0 break-words">
                    <h2 class="text-xl font-semibold">{{ $type->name }}</h2>
                    <p class="my-1 text-stone-600">{{ $type->description }}</p>
                    <p class="text-sm">{{ $type->rooms_count }} {{ Str::plural('room', $type->rooms_count) }} · Sleeps {{ $type->capacity }} · {{ $type->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <span>€{{ number_format($type->price_per_night_cents / 100, 2) }} / night</span>
                <x-inventory-actions resource="room-types" :item="$type" :label="$type->name" />
            </li>
        @empty
            <li class="p-6">No room types yet.</li>
        @endforelse
    </ul>
    {{ $types->links() }}
</x-admin-layout>
