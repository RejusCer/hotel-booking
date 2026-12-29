<x-layout title="Your account">
    <p class="break-words text-xl">{{ auth()->user()->name }}</p>
    <p class="break-words text-stone-600">{{ auth()->user()->email }}</p>
    <div class="mt-6 flex gap-5">
        <a class="underline" href="{{ route('reservations.index') }}">My reservations</a>
        <a class="underline" href="{{ route('rooms.index') }}">Find a room</a>
    </div>
    @can('accessAdmin', App\Models\User::class)
        <a class="mt-6 inline-block underline" href="{{ route('admin') }}">Administration</a>
    @endcan
    <form class="mt-8" method="post" action="{{ route('logout') }}">
        @csrf
        <x-button>Sign out</x-button>
    </form>
</x-layout>
