<x-layout title="Welcome back">
    <form method="post" action="{{ route('login') }}" class="grid gap-5">
        @csrf
        <x-field name="email" label="Email address" type="email" />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" />
        <x-button>Sign in</x-button>
    </form>
    <p class="mt-7 text-center text-sm">New here? <a href="{{ route('register') }}" class="font-semibold underline underline-offset-4">Create account</a></p>
</x-layout>
