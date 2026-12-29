<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Tests\AppliesTestMigrations;
use Tests\TestCase;

class CustomerBookingTest extends TestCase
{
    use AppliesTestMigrations;

    private Room $room;

    private array $dates;

    private array $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $type = RoomType::factory()->create(['capacity' => 2, 'price_per_night_cents' => 8099]);
        $this->room = Room::factory()->for($type)->create();
        $this->dates = ['check_in' => today()->addWeek()->toDateString(), 'check_out' => today()->addDays(10)->toDateString(), 'guests' => 2];
        $this->booking = ['room_id' => $this->room->id, 'reviewed_rate' => 8099] + $this->dates;
    }

    private function review(): string
    {
        return route('reservations.create', [$this->room] + $this->dates);
    }

    public function test_catalogue_and_search_only_offer_eligible_inventory(): void
    {
        $inactive = RoomType::factory()->create(['is_active' => false]);
        Room::factory()->for($inactive)->create();
        $maintenance = Room::factory()->for($this->room->roomType)->create(['status' => RoomStatus::Maintenance]);
        $small = RoomType::factory()->create(['capacity' => 1]);
        Room::factory()->for($small)->create();
        $this->get('/')->assertOk()->assertSee($this->room->roomType->name)->assertDontSee($inactive->name);
        $this->get(route('rooms.show', $inactive))->assertNotFound();
        $this->get(route('rooms.show', $small))->assertOk()->assertSee('Choose your dates');
        $this->get(route('rooms.index', $this->dates))->assertOk()->assertSee($this->room->roomType->name)
            ->assertDontSee($small->name)->assertDontSee($inactive->name);
        $this->get(route('rooms.show', [$this->room->roomType] + $this->dates))->assertOk()
            ->assertSee($this->review())->assertDontSee('Room '.$maintenance->number);
        Reservation::factory()->for($this->room)->create($this->dates);
        $this->get(route('rooms.index', $this->dates))->assertOk()->assertSee('No rooms match');
    }

    public function test_guest_returns_to_review_after_registration(): void
    {
        $this->get('/reservations')->assertRedirectToRoute('login');
        $this->post('/reservations', $this->booking)->assertRedirectToRoute('login');
        $this->get($this->review())->assertRedirectToRoute('login');
        $this->post('/register', ['name' => 'Sam', 'email' => 'sam@example.org', 'password' => 'strong-password', 'password_confirmation' => 'strong-password'])
            ->assertRedirect($this->review());
        $this->get($this->review())->assertOk()->assertSee('€242.97')->assertSee('Confirm reservation');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_customer_confirms_views_and_cancels_their_stay(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer);
        $this->get('/reservations')->assertOk()->assertSee('You have no reservations');
        $this->post('/reservations', $this->booking + ['user_id' => User::factory()->create()->id, 'total_price_cents' => 1, 'status' => 'cancelled'])
            ->assertRedirect();
        $reservation = $customer->reservations()->sole();
        $this->assertSame(24297, $reservation->total_price_cents);
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->room->roomType->update(['price_per_night_cents' => 1]);
        $url = route('reservations.show', $reservation);
        $this->get($url)->assertOk()->assertSee('Your reservation is confirmed')->assertSee('€242.97')->assertSee('€80.99');
        $this->get('/reservations')->assertOk()->assertSee($url)->assertSee('Confirmed');
        $this->patch(route('reservations.cancel', $reservation))->assertRedirect($url);
        $this->get($url)->assertOk()->assertSee('Cancelled')->assertDontSee('Confirm cancellation');
        $this->assertSame(ReservationStatus::Cancelled, $reservation->refresh()->status);
        $this->get($this->review())->assertOk();
    }

    public function test_customer_cannot_list_view_or_cancel_another_customers_booking(): void
    {
        $other = Reservation::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->get('/reservations')->assertOk()->assertSee('You have no reservations')->assertDontSee($other->room->roomType->name);
        $this->get(route('reservations.show', $other))->assertForbidden();
        $this->patch(route('reservations.cancel', $other))->assertForbidden();
        $this->assertSame(ReservationStatus::Confirmed, $other->refresh()->status);
    }

    public function test_incomplete_search_and_invalid_confirmation_are_rejected(): void
    {
        $this->get('/rooms?guests=2')->assertRedirectToRoute('home')->assertSessionHasErrors(['check_in', 'check_out']);
        $this->actingAs(User::factory()->create());
        $this->post('/reservations', ['room_id' => -1, 'guests' => '2.5', 'check_in' => '2020-12-01', 'check_out' => '2020-11-01'])
            ->assertSessionHasErrors(['room_id', 'guests', 'check_in', 'check_out', 'reviewed_rate']);
        $this->post('/reservations', ['guests' => 3] + $this->booking)->assertSessionHasErrors('guests');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_changed_rate_and_stale_availability_require_another_review(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get($this->review())->assertOk();
        $this->room->roomType->update(['price_per_night_cents' => 9500]);
        $this->from($this->review())->post('/reservations', $this->booking)->assertRedirect($this->review())->assertSessionHasErrors('rate');
        $this->get($this->review())->assertOk()->assertSee('€285');
        $this->assertDatabaseCount('reservations', 0);
        Reservation::factory()->for($this->room)->create($this->dates);
        $this->post('/reservations', ['reviewed_rate' => 9500] + $this->booking)->assertSessionHasErrors('room_id');
        $this->get($this->review())->assertRedirectToRoute('rooms.index', $this->dates);
        $this->assertDatabaseCount('reservations', 1);
    }
}
