<?php

namespace Tests\Feature;

use App\Actions\Reservations\CreateReservation;
use App\Enums\ReservationStatus;
use App\Models\Room;
use App\Models\User;
use App\Services\Stay;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class ConcurrentReservationTest extends TestCase
{
    public function test_a_waiting_booking_rechecks_availability_after_the_first_transaction_commits(): void
    {
        // Both sessions need committed fixtures, so this test manages its own cleanup.
        $this->artisan('migrate')->assertSuccessful();
        $room = Room::factory()->create();
        $type = $room->roomType;
        $users = User::factory()->count(2)->create();
        $arrival = today(config('hotel.timezone'))->addWeek();
        $stay = new Stay($arrival->toDateString(), $arrival->addDays(2)->toDateString(), 1);
        $worker = new Process([
            PHP_BINARY, base_path('tests/Fixtures/competing-reservation.php'),
            $users[1]->id, $room->id, $stay->checkIn, $stay->checkOut,
        ], base_path(), ['APP_ENV' => 'testing', 'DB_CONNECTION' => 'mysql', 'DB_DATABASE' => 'testing', 'DB_URL' => '']);
        $worker->setTimeout(15);

        try {
            DB::transaction(function () use ($room, $users, $stay, $worker) {
                app(CreateReservation::class)->handle($users[0], $room->id, $stay);
                $worker->start();
                $deadline = microtime(true) + 10;
                do {
                    $id = (int) $worker->getOutput();
                    if ($id && DB::table('information_schema.PROCESSLIST')->where('ID', $id)
                        ->where('INFO', 'like', '%from `rooms`%for update%')->exists()) {
                        return;
                    }
                    usleep(20000);
                } while ($worker->isRunning() && microtime(true) < $deadline);

                $this->fail('The second connection never waited for the room lock. '.$worker->getErrorOutput());
            });

            $this->assertSame(0, $worker->wait(), $worker->getErrorOutput());
            $this->assertStringEndsWith('conflict', $worker->getOutput());
            $winner = $room->reservations()->sole();
            $this->assertSame($users[0]->id, $winner->user_id);
            $this->assertSame(ReservationStatus::Confirmed, $winner->status);
        } finally {
            $worker->stop();
            $room->reservations()->delete();
            $room->delete();
            $type->delete();
            $users->each->delete();
        }
    }
}
