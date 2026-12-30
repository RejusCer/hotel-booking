<x-admin-layout title="Customers">
    <p>Find a registered customer to manage their details or book a room.</p>
    <form method="get" class="inventory-form my-6 flex flex-wrap items-end gap-4">
        <label class="grow">Name or email<input type="search" name="q" value="{{ request('q') }}"></label>
        <button class="stay-link cursor-pointer">Search</button>
        <a class="py-3 underline" href="{{ route('admin.customers.index') }}">Clear</a>
    </form>
    <ul class="mb-5 divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
        @forelse($customers as $customer)
            <li class="grid items-center gap-3 p-5 sm:grid-cols-[1fr_auto_auto] sm:gap-8">
                <a class="min-w-0 wrap-anywhere" href="{{ route('admin.customers.show', $customer) }}">
                    <strong class="underline">{{ $customer->name }}</strong><br>{{ $customer->email }}
                </a>
                <span>{{ $customer->reservations_count }} {{ Str::plural('reservation', $customer->reservations_count) }}</span>
                <a class="font-semibold underline" href="{{ route('admin.reservations.create', $customer) }}">Book a room →</a>
            </li>
        @empty
            <li class="p-5">No customers found.</li>
        @endforelse
    </ul>
    {{ $customers->links() }}
</x-admin-layout>
