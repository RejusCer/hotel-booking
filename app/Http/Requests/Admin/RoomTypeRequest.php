<?php

namespace App\Http\Requests\Admin;

use App\Models\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomTypeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique(RoomType::class)->ignore($this->route('room_type'))],
            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'between:1,65535'],
            'price' => ['required', 'numeric', 'min:0.01', 'regex:/^[0-9]{1,10}(?:[.][0-9]{1,2})?$/'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributesForStorage(): array
    {
        [$whole, $fraction] = array_pad(explode('.', $this->validated('price')), 2, '');

        return $this->safe()->except('price') + [
            'price_per_night_cents' => (int) $whole * 100 + (int) str_pad($fraction, 2, '0'),
        ];
    }
}
