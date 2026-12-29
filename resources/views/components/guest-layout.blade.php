@props(['title', 'banner' => false])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Hotel Booking</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#faf8f2] text-[#183d39]">
    <header class="bg-[#113632] text-white">
        <nav class="guest-width flex flex-wrap items-center gap-x-6 gap-y-3 py-5 text-sm" aria-label="Main">
            <a href="{{ route('home') }}" class="mr-auto flex items-center gap-2 text-lg font-semibold tracking-tight sm:text-xl">
                <svg viewBox="0 0 40 44" class="w-8 text-[#ffdb9c]" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 41V19a17 17 0 0 1 34 0v22H3ZM12 41V15m16 0v26M12 26h16"/>
                    <circle cx="20" cy="15" r="3" fill="currentColor"/>
                </svg>
                Hotel Booking
            </a>
            <a class="hover:underline" href="{{ route('rooms.index') }}">Rooms</a>
            @auth
                <a class="hover:underline" href="{{ route('reservations.index') }}">My reservations</a>
                <a class="hover:underline" href="{{ route('account') }}">My account</a>
            @else
                <a class="rounded-full border border-white/50 px-4 py-2 hover:bg-white/10" href="{{ route('login') }}">Sign in</a>
            @endauth
        </nav>
    </header>
    <main>
        @if($banner)
            <div class="bg-[#113632] lake-banner bg-cover bg-[60%_center] sm:bg-center">
                <div class="bg-linear-to-r from-[#113632] via-[#113632]/60 to-transparent sm:bg-none">
                    <div class="guest-width flex min-h-64 flex-col justify-center pb-10 text-white md:min-h-80 lg:min-h-96">
                        <p class="mb-4 text-xs font-semibold tracking-[.24em] text-[#ffdb9c] uppercase">Rooms &amp; suites</p>
                        <h1 class="stay-heading max-w-44 text-4xl sm:max-w-none sm:text-5xl md:text-6xl lg:text-7xl">Find your stay</h1>
                    </div>
                </div>
            </div>
        @endif
        <div @class(['guest-width pb-16', 'relative -mt-10' => $banner, 'pt-10' => !$banner])>
            @if(session('status'))
                <p class="mb-5 rounded-xl bg-teal-100 p-4" role="status">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <ul role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-900">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif
            {{ $slot }}
        </div>
    </main>
</body>
</html>
