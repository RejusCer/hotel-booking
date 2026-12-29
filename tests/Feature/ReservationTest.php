<?php

namespace Tests\Feature;

use App\Actions\Reservations\CancelReservation;
use App\Actions\Reservations\CreateReservation;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\RoomAvailabilityService;
use App\Services\Stay;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\AppliesTestMigrations;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use AppliesTestMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        // Midnight in Vilnius, still the previous date in UTC.
        $this->travelTo('2030-03-19 22:00:00 UTC');
    }

    private function available(Room $room, Stay $stay): bool
    {
        return app(RoomAvailabilityService::class)->availableRooms($stay)->whereKey($room)->exists();
    }

    public static function invalidStays(): array
    {
        return [
            'yesterday at hotel' => ['2030-03-19', '2030-03-21', 1],
            'same day' => ['2030-03-20', '2030-03-20', 1],
            'reversed' => ['2030-03-23', '2030-03-22', 1],
            'invalid date' => ['2030-03-32', '2030-04-04', 1],
            'invalid departure' => ['2030-03-23', '2030-04-31', 1],
            'zero guests' => ['2030-03-20', '2030-03-21', 0],
        ];
    }

    #[DataProvider('invalidStays')]
    public function test_invalid_stays_are_rejected(string $arrival, string $departure, int $guests): void
    {
        $this->expectException(ValidationException::class);
        new Stay($arrival, $departure, $guests);
    }

    public static function ranges(): array
    {
        return [
            'before' => [20, 22, true],
            'adjacent before' => [20, 23, true],
            'left overlap' => [22, 24, false],
            'identical' => [23, 27, false],
            'contained' => [24, 26, false],
            'surrounding' => [22, 28, false],
            'right overlap' => [26, 28, false],
            'adjacent after' => [27, 28, true],
            'after' => [28, 30, true],
        ];
    }

    #[DataProvider('ranges')]
    public function test_search_and_creation_agree_on_overlap(int $start, int $end, bool $available): void
    {
        $existing = Reservation::factory()->create(['check_in' => '2030-03-23', 'check_out' => '2030-03-27']);
        $stay = new Stay("2030-03-$start", "2030-03-$end", 1);
        $this->assertSame($available, $this->available($existing->room, $stay));
        if (! $available) {
            $this->expectException(ValidationException::class);
        }
        $booking = app(CreateReservation::class)->handle($existing->user, $existing->room_id, $stay);
        $this->assertSame(ReservationStatus::Confirmed, $booking->status);
    }

    public static function exclusions(): array
    {
        return ['maintenance' => ['maintenance'], 'inactive type' => ['inactive'], 'over capacity' => ['capacity'], 'checked in' => ['occupied']];
    }

    #[DataProvider('exclusions')]
    public function test_unavailable_inventory_cannot_be_booked(string $reason): void
    {
        $type = RoomType::factory()->create(['is_active' => $reason !== 'inactive', 'capacity' => 1]);
        $room = Room::factory()->for($type)->create(['status' => $reason === 'maintenance' ? RoomStatus::Maintenance : RoomStatus::Active]);
        if ($reason === 'occupied') {
            Reservation::factory()->for($room)->create(['status' => ReservationStatus::CheckedIn, 'check_in' => '2030-03-20', 'check_out' => '2030-03-22']);
        }
        $stay = new Stay('2030-03-20', '2030-03-21', $reason === 'capacity' ? 2 : 1);
        $this->assertFalse($this->available($room, $stay));
        $this->expectException(ValidationException::class);
        app(CreateReservation::class)->handle(User::factory()->create(), $room->id, $stay);
    }

    public function test_price_is_read_at_confirmation_and_preserved_across_rate_changes_and_daylight_saving(): void
    {
        $user = User::factory()->create();
        $type = RoomType::factory()->create(['capacity' => 2]);
        $room = Room::factory()->for($type)->create();
        $stay = new Stay('2030-03-30', '2030-04-02', 2);
        $this->assertTrue($this->available($room, $stay));
        $type->update(['price_per_night_cents' => 12999]);
        app(CreateReservation::class)->handle($user, $room->id, $stay);
        $type->update(['price_per_night_cents' => 15000]);
        $booking = $user->reservations()->sole();
        $this->assertTrue($booking->room->is($room));
        $this->assertSame(2, $booking->guests);
        $this->assertSame('2030-03-30', $booking->check_in->toDateString());
        $this->assertSame('EUR', $booking->currency);
        $this->assertSame(12999, $booking->price_per_night_cents);
        $this->assertSame(38997, $booking->total_price_cents);
    }

    public function test_owner_can_cancel_and_room_can_be_rebooked_on_arrival_day(): void
    {
        $room = Room::factory()->create();
        $user = User::factory()->create();
        $stay = new Stay('2030-03-20', '2030-03-21', 1);
        $booking = app(CreateReservation::class)->handle($user, $room->id, $stay);
        $this->assertSame($booking->price_per_night_cents, $booking->total_price_cents);
        app(CancelReservation::class)->handle($user, $booking);
        $this->assertSame(ReservationStatus::Cancelled, $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->cancelled_at);
        $this->assertTrue($this->available($room, $stay));
        app(CreateReservation::class)->handle($user, $room->id, $stay);
        $this->expectException(ValidationException::class);
        app(CancelReservation::class)->handle($user, $booking);
    }

    public function test_other_customers_cannot_view_or_cancel(): void
    {
        $booking = Reservation::factory()->create();
        $other = User::factory()->create();
        $this->assertFalse($other->can('view', $booking));
        $this->assertTrue($booking->user->can('view', $booking));
        $this->expectException(AuthorizationException::class);
        app(CancelReservation::class)->handle($other, $booking);
    }

    public function test_admin_can_cancel_but_history_is_retained(): void
    {
        $booking = Reservation::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::Administrator]);
        app(CancelReservation::class)->handle($admin, $booking);
        $this->actingAs($admin)->delete("/admin/rooms/$booking->room_id")->assertSessionHasErrors('room');
        $this->assertModelExists($booking);
    }

    public function test_active_bookings_protect_room_and_capacity(): void
    {
        $room = Room::factory()->for(RoomType::factory()->state(['capacity' => 3]))->create();
        Reservation::factory()->for($room)->create(['guests' => 3]);
        $this->actingAs(User::factory()->create(['role' => UserRole::Administrator]));
        $url = "/admin/rooms/$room->id";
        $this->put($url, ['number' => $room->number, 'room_type_id' => $room->room_type_id, 'status' => 'maintenance'])->assertSessionHasErrors('room');
        $this->put($url, ['number' => $room->number, 'room_type_id' => RoomType::factory()->create()->id, 'status' => 'active'])->assertSessionHasErrors('room');
        $this->put("/admin/room-types/$room->room_type_id", ['name' => 'Suite', 'capacity' => 2, 'price' => '100', 'is_active' => 1])->assertSessionHasErrors('capacity');
        $this->assertSame(RoomStatus::Active, $room->refresh()->status);
        $this->assertSame(3, $room->roomType->capacity);
    }

    public function test_a_stay_selected_before_midnight_is_revalidated_at_booking(): void
    {
        $stay = new Stay('2030-03-20', '2030-03-22', 1);
        $room = Room::factory()->create();
        $this->assertTrue($this->available($room, $stay));
        $this->travel(1)->day();

        $this->expectException(ValidationException::class);
        app(CreateReservation::class)->handle(User::factory()->create(), $room->id, $stay);
    }

    public static function nonCancellableStays(): array
    {
        return [
            'already started' => [ReservationStatus::Confirmed, '2030-03-19'],
            'checked in' => [ReservationStatus::CheckedIn, '2030-03-20'],
            'checked out' => [ReservationStatus::CheckedOut, '2030-03-20'],
        ];
    }

    #[DataProvider('nonCancellableStays')]
    public function test_cancellation_rejects_started_or_completed_stays(ReservationStatus $status, string $arrival): void
    {
        $booking = Reservation::factory()->create(['status' => $status, 'check_in' => $arrival]);
        $this->expectException(ValidationException::class);
        app(CancelReservation::class)->handle($booking->user, $booking);
    }
}
