@props(['cents', 'currency' => config('hotel.currency')])
{{ $currency === 'EUR' ? '€' : $currency.' ' }}{{ number_format(intdiv($cents, 100)) }}{{ $cents % 100 ? sprintf('.%02d', $cents % 100) : '' }}
