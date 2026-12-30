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
<body class="min-h-dvh bg-[#faf8f2] text-[#183d39]">
    <header class="bg-[#183d39] text-white">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-3 px-5 py-5" aria-label="Administration">
            <a class="mr-auto text-xl font-semibold" href="{{ route('admin') }}">Hotel Booking</a>
            <a class="hover:underline" href="{{ route('account') }}">My account</a>
            <div class="order-last flex w-full flex-wrap gap-x-5 gap-y-3 lg:order-none lg:w-auto">
                <a class="hover:underline" href="{{ route('admin') }}">Dashboard</a>
                @foreach (['reservations' => 'Reservations', 'customers' => 'Customers', 'rooms' => 'Rooms', 'room-types' => 'Room types'] as $path => $label)
                    <a href="{{ route('admin.'.$path.'.index') }}" class="hover:underline aria-current:text-[#ffdb9c] aria-current:underline underline-offset-4"
                        @if(request()->routeIs('admin.'.$path.'.*')) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    </header>
    <main class="mx-auto max-w-5xl px-5 py-10">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <h1 class="hotel-title text-4xl sm:text-5xl">{{ $title }}</h1>
            {{ $actions ?? '' }}
        </div>
        @if(session('status'))
            <p role="status" class="mb-5 rounded-lg bg-teal-100 p-4">{{ session('status') }}</p>
        @endif
        @if($errors->any())
            <ul role="alert" class="mb-5 rounded-lg bg-red-50 p-4 text-red-900">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
