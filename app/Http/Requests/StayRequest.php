<?php

namespace App\Http\Requests;

use App\Services\Stay;
use Illuminate\Foundation\Http\FormRequest;

class StayRequest extends FormRequest
{
    protected $redirectRoute = 'home';

    public function rules(): array
    {
        if (! $this->routeIs('reservations.*') && ! $this->hasAny(['check_in', 'check_out', 'guests'])) {
            return [];
        }

        $rules = Stay::rules();

        if ($this->routeIs('reservations.store')) {
            $rules['room_id'] = ['required', 'integer', 'exists:rooms,id'];
            $rules['reviewed_rate'] = ['required', 'integer', 'min:1'];
        }

        return $rules;
    }

    public function stay(): Stay
    {
        return new Stay($this->validated('check_in'), $this->validated('check_out'), (int) $this->validated('guests'));
    }
}
