<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final readonly class Stay
{
    public function __construct(public string $checkIn, public string $checkOut, public int $guests)
    {
        Validator::make($this->parameters(), self::rules())->validate();
    }

    public static function rules(): array
    {
        return [
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.today(config('hotel.timezone'))->toDateString()],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'between:1,65535'],
        ];
    }

    public function parameters(): array
    {
        return ['check_in' => $this->checkIn, 'check_out' => $this->checkOut, 'guests' => $this->guests];
    }

    public function ensureArrivalIsCurrent(): void
    {
        if ($this->checkIn < today(config('hotel.timezone'))->toDateString()) {
            throw ValidationException::withMessages(['check_in' => 'Check-in cannot be in the past.']);
        }
    }
}
