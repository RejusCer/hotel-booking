@props(['title'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Hotel Booking</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#faf8f2] text-[#183d39] md:grid md:grid-cols-2">
    <header class="hotel-art flex min-h-44 items-start p-6 sm:p-10 md:min-h-dvh lg:p-14">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-xl font-semibold tracking-tight text-white">
            <svg viewBox="0 0 40 44" class="w-9 text-[#ffdb9c]" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M3 41V19a17 17 0 0 1 34 0v22H3ZM12 41V15m16 0v26M12 26h16"/>
                <circle cx="20" cy="15" r="3" fill="currentColor"/>
            </svg>
            Hotel Booking
        </a>
    </header>
    <main class="flex items-center justify-center px-6 py-12 sm:px-12">
        <div class="w-full max-w-sm">
            <h1 class="hotel-title mb-7 text-4xl sm:text-5xl">{{ $title }}</h1>
            {{ $slot }}
        </div>
    </main>
</body>
</html>
