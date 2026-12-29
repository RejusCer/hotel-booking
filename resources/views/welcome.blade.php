<x-guest-layout title="Rooms & suites" :banner="true">
    <x-stay-search :stay="$stay" :action="route('rooms.index')" />
    <div class="mt-10 mb-6 flex items-baseline justify-between gap-3">
        <h2 class="stay-heading text-4xl">{{ $stay ? 'Available rooms' : 'Our rooms' }}</h2>
        @if($stay)
            <a class="shrink-0 underline underline-offset-4" href="{{ route('rooms.index') }}">Clear dates</a>
        @endif
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($types as $type)
            <a class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white transition-shadow hover:shadow-lg"
               href="{{ route('rooms.show', [$type] + ($stay?->parameters() ?? [])) }}">
                <x-room-art :type="$type" />
                <div class="flex grow flex-col gap-3 p-5">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h3 class="stay-heading min-w-0 text-2xl wrap-anywhere">{{ $type->name }}</h3>
                        <span class="text-sm text-stone-600">Sleeps {{ $type->capacity }}</span>
                    </div>
                    <p class="mb-2 grow text-stone-600 wrap-anywhere">{{ $type->description }}</p>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-stone-200 pt-4">
                        <span><strong class="text-lg"><x-money :cents="$type->price_per_night_cents" /></strong> / night</span>
                        <span class="text-sm font-semibold group-hover:underline">View room →</span>
                    </div>
                </div>
            </a>
        @empty
            <p class="stay-panel col-span-full">{{ $stay ? 'No rooms match this stay. Try different dates or fewer guests.' : 'There are no rooms to display right now.' }}</p>
        @endforelse
    </div>
</x-guest-layout>
