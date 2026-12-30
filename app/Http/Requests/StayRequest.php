<?php

namespace App\Http\Requests;

use App\Services\Stay;
use Illuminate\Foundation\Http\FormRequest;

class StayRequest extends FormRequest
{
    protected $redirectRoute = 'home';

    public function rules(): array
    {
        if (! $this->routeIs('reservations.*', 'admin.reservations.store') && ! $this->hasAny(['check_in', 'check_out', 'guests'])) {
            return [];
        }

        $rules = Stay::rules();

        if ($this->routeIs('reservations.store', 'admin.reservations.store')) {
            $rules['room_id'] = ['required', 'integer', 'exists:rooms,id'];
            $rules['reviewed_rate'] = ['required', 'integer', 'min:1'];
        }

        return $rules;
    }

    protected function getRedirectUrl(): string
    {
        if ($this->routeIs('admin.reservations.*')) {
            return route('admin.reservations.create', $this->route('customer'));
        }

        return parent::getRedirectUrl();
    }

    public function stay(): Stay
    {
        return new Stay($this->validated('check_in'), $this->validated('check_out'), (int) $this->validated('guests'));
    }
}
