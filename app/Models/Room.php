<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['room_type_id', 'number', 'status'])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    protected function casts(): array
    {
        return ['status' => RoomStatus::class];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
