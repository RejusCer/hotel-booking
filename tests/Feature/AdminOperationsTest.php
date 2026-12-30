<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Tests\AppliesTestMigrations;
use Tests\TestCase;

class AdminOperationsTest extends TestCase
{
    use AppliesTestMigrations;

    private User $admin;

    private User $customer;

    private array $dates;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2030-03-19 22:30:00 UTC');
        $this->admin = User::factory()->create(['role' => UserRole::Administrator]);
        $this->customer = User::factory()->create(['name' => 'Alice Jones']);
        $this->dates = ['check_in' => '2030-03-20', 'check_out' => '2030-03-22', 'guests' => 1];
        $this->withoutVite()->actingAs($this->admin);
    }

    public function test_customers_cannot_manage_stays_or_other_customers(): void
    {
        $booking = Reservation::factory()->for($this->customer)->create($this->dates);
        $url = "/admin/reservations/$booking->id";
        $customer = "/admin/customers/{$this->customer->id}";
        $this->actingAs($this->customer);
        foreach (['/admin/reservations', $url, '/admin/customers', $customer, "$customer/reservations/create"] as $path) {
            $this->get($path)->assertForbidden();
        }
        foreach (['check-in', 'check-out', 'cancel'] as $action) {
            $this->patch("$url/$action")->assertForbidden();
        }
        $this->patch($customer)->assertForbidden();
        $this->post("$customer/reservations")->assertForbidden();
        $this->assertSame(ReservationStatus::Confirmed, $booking->refresh()->status);
    }

    public function test_dashboard_counts_occupied_active_rooms_and_lists_due_guests_in_hotel_time(): void
    {
        $this->get('/admin')->assertOk()->assertSee('0 of 0 active rooms');
        $arrival = Reservation::factory()->for($this->customer)->create($this->dates);
        $departure = Reservation::factory()->create(['check_in' => '2030-03-17', 'check_out' => '2030-03-20', 'status' => ReservationStatus::CheckedIn]);
        $maintenance = Room::factory()->create(['status' => RoomStatus::Maintenance]);
        $this->get('/admin')->assertOk()->assertSee('50%')->assertSee('1 of 2 active rooms')
            ->assertSee(route('admin.reservations.show', $arrival))->assertSee(route('admin.reservations.show', $departure));
        $this->get('/admin/rooms?status=maintenance')->assertOk()->assertSee('Room '.$maintenance->number)->assertDontSee('Room '.$arrival->room->number);
    }

    public function test_reservation_search_combines_filters_and_excludes_checkout_night(): void
    {
        $booking = Reservation::factory()->for($this->customer)->create($this->dates);
        $cancelled = Reservation::factory()->for($this->customer)->create(['status' => ReservationStatus::Cancelled] + $this->dates);
        $this->get('/admin/reservations?q=Jones&date=2030-03-21&status=confirmed')->assertOk()
            ->assertSee(route('admin.reservations.show', $booking))->assertDontSee(route('admin.reservations.show', $cancelled));
        $this->get('/admin/reservations?date=2030-03-22')->assertSee('No reservations found');
        $this->get('/admin/reservations?status=unknown&date=bad')->assertSessionHasErrors(['status', 'date']);
        $this->get('/admin/reservations?q='.urlencode($booking->room->number))->assertSee('Alice Jones');
    }

    public function test_staff_can_find_and_update_customers_without_changing_privileges(): void
    {
        $customer = $this->customer;
        $url = "/admin/customers/$customer->id";
        $this->get('/admin/customers?q=Alice')->assertOk()->assertSee($customer->email)->assertDontSee($this->admin->email);
        $this->get($url)->assertOk()->assertSee('Reservation history');
        $this->patch($url, ['name' => 'Changed', 'email' => $this->admin->email])->assertSessionHasErrors('email');
        $this->patch($url, ['name' => 'Changed', 'email' => 'changed@example.org', 'role' => 'administrator'])->assertRedirect($url);
        $this->assertSame('changed@example.org', $customer->refresh()->email);
        $this->assertNull($customer->email_verified_at);
        $this->assertSame(UserRole::Customer, $customer->role);
        $this->get('/admin/customers/'.$this->admin->id)->assertNotFound();
        $this->patch('/admin/customers/'.$this->admin->id)->assertNotFound();
    }

    public function test_staff_can_book_for_a_customer_with_live_rates_and_cancel(): void
    {
        $room = Room::factory()->for(RoomType::factory()->state(['price_per_night_cents' => 8150]))->create();
        $url = '/admin/customers/'.$this->customer->id.'/reservations';
        $this->get("$url/create")->assertOk()->assertSee('Check availability');
        $this->get("$url/create?".http_build_query($this->dates))->assertOk()->assertSee('€163')->assertSee('Confirm room '.$room->number);
        $data = $this->dates + ['room_id' => $room->id, 'reviewed_rate' => 8150, 'total_price_cents' => 1, 'user_id' => $this->admin->id];
        $this->post($url, [])->assertSessionHasErrors(['check_in', 'check_out', 'guests', 'room_id', 'reviewed_rate']);
        $this->post($url, ['reviewed_rate' => 1] + $data)->assertSessionHasErrors('rate');
        $this->post($url, $data)->assertRedirect();
        $reservation = $this->customer->reservations()->sole();
        $this->assertSame(16300, $reservation->total_price_cents);
        $this->post($url, $data)->assertSessionHasErrors('room_id');
        $this->post('/admin/customers/'.$this->admin->id.'/reservations', $data)->assertNotFound();
        $this->get("$url/create?".http_build_query($this->dates))->assertSee('No rooms match');
        $this->patch("/admin/reservations/$reservation->id/cancel")->assertRedirect();
        $this->assertSame(ReservationStatus::Cancelled, $reservation->refresh()->status);
    }

    public function test_check_in_and_early_checkout_are_recorded_once_and_preserve_the_price(): void
    {
        $booking = Reservation::factory()->create($this->dates);
        $url = "/admin/reservations/$booking->id";
        $this->get($url)->assertOk()->assertSee('Check in');
        $this->patch("$url/check-out")->assertSessionHasErrors('reservation');
        $this->patch("$url/check-in")->assertRedirect($url);
        $this->assertSame(ReservationStatus::CheckedIn, $booking->refresh()->status);
        $this->assertNotNull($booking->checked_in_at);
        $this->get($url)->assertOk()->assertSee('Confirm checkout')->assertDontSee('Cancel reservation');
        $this->patch("$url/check-in")->assertSessionHasErrors('reservation');
        $this->patch("$url/cancel")->assertSessionHasErrors('reservation');
        $this->patch("$url/check-out")->assertRedirect($url);
        $this->assertSame(ReservationStatus::CheckedOut, $booking->refresh()->status);
        $this->assertNotNull($booking->checked_out_at);
        $this->assertSame(16000, $booking->total_price_cents);
        $this->patch("$url/check-out")->assertSessionHasErrors('reservation');
        $this->patch("$url/check-in")->assertSessionHasErrors('reservation');
    }

    public function test_turnover_requires_previous_checkout_even_on_scheduled_departure_day(): void
    {
        $old = Reservation::factory()->create(['check_in' => '2030-03-18', 'check_out' => '2030-03-20', 'status' => ReservationStatus::CheckedIn]);
        $room = $old->room;
        $this->get("/admin/rooms/$room->id/edit")->assertOk()
            ->assertSee('Maintenance and room type changes are unavailable')
            ->assertSee(route('admin.reservations.show', $old));
        $this->put("/admin/rooms/$room->id", ['room_type_id' => $room->room_type_id, 'number' => $room->number, 'status' => 'maintenance'])->assertSessionHasErrors('room');
        $new = Reservation::factory()->for($room)->create($this->dates);
        $this->patch("/admin/reservations/$new->id/check-in")->assertSessionHasErrors('room');
        $this->patch("/admin/reservations/$old->id/check-out")->assertRedirect();
        $this->patch("/admin/reservations/$new->id/check-in")->assertRedirect();
        $this->assertSame(ReservationStatus::CheckedIn, $new->refresh()->status);
    }

    public function test_arrival_rejects_future_expired_cancelled_and_maintenance_stays(): void
    {
        foreach ([['check_in' => '2030-03-21'], ['check_in' => '2030-03-18', 'check_out' => '2030-03-20'], ['status' => ReservationStatus::Cancelled]] as $attributes) {
            $booking = Reservation::factory()->create($attributes + $this->dates);
            $this->patch("/admin/reservations/$booking->id/check-in")->assertSessionHasErrors('reservation');
        }
        $booking = Reservation::factory()->for(Room::factory()->state(['status' => RoomStatus::Maintenance]))->create($this->dates);
        $this->patch("/admin/reservations/$booking->id/check-in")->assertSessionHasErrors('room');
    }
}
