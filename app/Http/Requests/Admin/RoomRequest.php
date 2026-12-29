<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:20', Rule::unique(Room::class)->ignore($this->route('room'))],
            'room_type_id' => ['required', 'integer', Rule::exists(RoomType::class, 'id')],
            'status' => ['required', Rule::enum(RoomStatus::class)],
        ];
    }
}
