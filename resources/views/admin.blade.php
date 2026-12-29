<x-layout title="Administration">
    <p class="mb-6 break-words">Signed in as {{ auth()->user()->name }}</p>
    <a class="underline" href="{{ route('account') }}">Back to your account</a>
</x-layout>
