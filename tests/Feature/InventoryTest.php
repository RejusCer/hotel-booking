<?php

namespace Tests\Feature;

use App\Enums\RoomStatus;
use App\Enums\UserRole;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\RoomInventorySeeder;
use Tests\AppliesTestMigrations;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use AppliesTestMigrations;

    private function signInAsAdmin(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create(['role' => UserRole::Administrator]));
    }

    public function test_inventory_is_restricted_to_administrators(): void
    {
        $room = Room::factory()->create();
        $this->get('/admin/rooms')->assertRedirectToRoute('login');
        $this->actingAs(User::factory()->create());
        foreach (['rooms' => $room->id, 'room-types' => $room->room_type_id] as $path => $id) {
            $url = '/admin/'.$path;
            $this->get($url)->assertForbidden();
            $this->get($url.'/create')->assertForbidden();
            $this->get("$url/$id/edit")->assertForbidden();
            $this->post($url)->assertForbidden();
            $this->put("$url/$id")->assertForbidden();
            $this->delete("$url/$id")->assertForbidden();
        }
        $this->assertModelExists($room);
    }

    public function test_admin_manages_room_types_and_rates_in_exact_cents(): void
    {
        $this->signInAsAdmin();
        $this->get('/admin/room-types/create')->assertOk();
        $data = ['name' => 'Garden suite', 'capacity' => 3, 'price' => '129.99', 'is_active' => '1', 'description' => 'Garden view'];
        $this->post('/admin/room-types', $data + ['price_per_night_cents' => 1])->assertRedirectToRoute('admin.room-types.index');
        $type = RoomType::where('name', $data['name'])->firstOrFail();
        $this->assertSame(12999, $type->price_per_night_cents);
        $this->get('/admin/room-types')->assertOk()->assertSee('Garden view')->assertSee('€129.99');
        $url = "/admin/room-types/$type->id";
        $this->get($url.'/edit')->assertOk()->assertSee('129.99');
        $this->put($url, ['price' => '75.5', 'is_active' => 0] + $data)->assertRedirectToRoute('admin.room-types.index');
        $this->assertFalse($type->refresh()->is_active);
        $this->assertSame(7550, $type->price_per_night_cents);
        $this->delete($url)->assertRedirectToRoute('admin.room-types.index');
        $this->assertModelMissing($type);
    }

    public function test_admin_can_assign_rooms_and_mark_them_under_maintenance(): void
    {
        $this->signInAsAdmin();
        $this->get('/admin/rooms/create')->assertOk()->assertSee('Create a room type first');
        $type = RoomType::factory()->create();
        $this->get('/admin/rooms/create')->assertOk()->assertSee($type->name);
        $data = ['number' => '001', 'room_type_id' => $type->id, 'status' => 'active'];
        $this->post('/admin/rooms', $data)->assertRedirectToRoute('admin.rooms.index');
        $room = $type->rooms()->sole();
        $this->assertTrue($room->roomType->is($type));
        $this->get('/admin/rooms')->assertOk()->assertSee('Room 001')->assertSee($type->name);
        $this->delete("/admin/room-types/$type->id")->assertSessionHasErrors('type');
        $this->assertModelExists($type);
        $url = "/admin/rooms/$room->id";
        $this->get($url.'/edit')->assertOk()->assertSee('001');
        $other = RoomType::factory()->create();
        $this->put($url, ['status' => 'maintenance', 'room_type_id' => $other->id] + $data)->assertRedirectToRoute('admin.rooms.index');
        $this->assertSame(RoomStatus::Maintenance, $room->refresh()->status);
        $this->assertTrue($room->roomType->is($other));
        $this->delete($url)->assertRedirectToRoute('admin.rooms.index');
        $this->assertModelMissing($room);
    }

    public function test_invalid_inventory_is_rejected(): void
    {
        $this->signInAsAdmin();
        $room = Room::factory()->create();
        $this->post('/admin/rooms', ['number' => $room->number, 'room_type_id' => -1, 'status' => 'booked'])
            ->assertSessionHasErrors(['number', 'room_type_id', 'status']);
        $this->post('/admin/room-types', ['name' => $room->roomType->name, 'capacity' => 0, 'price' => '1.001', 'is_active' => 2])
            ->assertSessionHasErrors(['name', 'capacity', 'price', 'is_active']);
        $this->put("/admin/room-types/$room->room_type_id", ['price' => '-1'])->assertSessionHasErrors('price');
    }

    public function test_seeding_twice_preserves_existing_inventory_and_staff_changes(): void
    {
        $this->seed(RoomInventorySeeder::class);
        $room = Room::where('number', '101')->firstOrFail();
        $room->update(['status' => RoomStatus::Maintenance]);
        $room->roomType->update(['price_per_night_cents' => 9500]);
        $this->seed(RoomInventorySeeder::class);
        $this->assertDatabaseCount('rooms', 8);
        $this->assertDatabaseCount('room_types', 3);
        $this->assertSame(RoomStatus::Maintenance, $room->refresh()->status);
        $this->assertSame(9500, $room->roomType->price_per_night_cents);
    }
}
