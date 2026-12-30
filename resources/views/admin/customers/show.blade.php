<x-admin-layout title="Customer details">
    <x-slot:actions><a class="stay-link" href="{{ route('admin.reservations.create', $customer) }}">+ New reservation</a></x-slot:actions>
    <form class="stay-panel inventory-form grid items-end gap-4 md:grid-cols-[1fr_1fr_auto]" method="post" action="{{ route('admin.customers.update', $customer) }}">
        @csrf
        @method('PATCH')
        <label>Full name<input required maxlength="255" name="name" value="{{ is_string(old('name')) ? old('name') : $customer->name }}"></label>
        <label>Email address<input required type="email" maxlength="255" name="email" value="{{ is_string(old('email')) ? old('email') : $customer->email }}"></label>
        <button class="stay-link cursor-pointer">Save changes</button>
    </form>
    <h2 class="stay-heading mt-9 mb-4 text-3xl">Reservation history</h2>
    <x-admin-reservations :reservations="$reservations" />
    <div class="mt-5">{{ $reservations->links() }}</div>
</x-admin-layout>
