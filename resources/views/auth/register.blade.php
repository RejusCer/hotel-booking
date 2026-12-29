<x-layout title="Create account">
    <form method="post" action="{{ route('register') }}" class="grid gap-4">
        @csrf
        <x-field name="name" label="Full name" maxlength="255" />
        <x-field name="email" label="Email address" type="email" maxlength="255" />
        <x-field name="password" label="Password (at least 8 characters)" type="password" autocomplete="new-password" minlength="8" />
        <x-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
        <x-button>Create account</x-button>
    </form>
    <p class="mt-7 text-center text-sm">Already registered? <a href="{{ route('login') }}" class="font-semibold underline underline-offset-4">Sign in</a></p>
</x-layout>
