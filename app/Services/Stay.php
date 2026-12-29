<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final readonly class Stay
{
    public function __construct(public string $checkIn, public string $checkOut, public int $guests)
    {
        Validator::make([
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $guests,
        ], [
            'check_in' => ['required', 'date_format:Y-m-d'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['integer', 'between:1,65535'],
        ])->validate();

        $this->ensureArrivalIsCurrent();
    }

    public function ensureArrivalIsCurrent(): void
    {
        if ($this->checkIn < today(config('hotel.timezone'))->toDateString()) {
            throw ValidationException::withMessages(['check_in' => 'Check-in cannot be in the past.']);
        }
    }
}
