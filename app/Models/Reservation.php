<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'check_in' => 'immutable_date',
            'check_out' => 'immutable_date',
            'guests' => 'integer',
            'status' => ReservationStatus::class,
            'price_per_night_cents' => 'integer',
            'total_price_cents' => 'integer',
            'checked_in_at' => 'immutable_datetime',
            'checked_out_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function canCheckIn(): bool
    {
        $today = today(config('hotel.timezone'))->toDateString();

        return $this->status === ReservationStatus::Confirmed
            && $this->check_in->toDateString() <= $today
            && $this->check_out->toDateString() > $today;
    }

    public function canBeCancelled(): bool
    {
        return $this->status === ReservationStatus::Confirmed
            && $this->check_in->toDateString() >= today(config('hotel.timezone'))->toDateString();
    }

    #[Scope]
    protected function blocking(Builder $query): void
    {
        $query->whereIn('status', ReservationStatus::blocking());
    }

    #[Scope]
    protected function overlapping(Builder $query, string $checkIn, string $checkOut): void
    {
        $query->blocking()->where('check_in', '<', $checkOut)->where('check_out', '>', $checkIn);
    }

    #[Scope]
    protected function currentOrUpcoming(Builder $query): void
    {
        $query->blocking()->where(function (Builder $active) {
            $active->where('check_out', '>', today(config('hotel.timezone'))->toDateString())
                ->orWhere('status', ReservationStatus::CheckedIn);
        });
    }
}
