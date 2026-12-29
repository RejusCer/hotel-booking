<?php

use App\Actions\Reservations\CreateReservation;
use App\Models\User;
use App\Services\Stay;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment('testing') || DB::connection()->getDriverName() !== 'mysql'
    || DB::selectOne('SELECT DATABASE() AS db', [], false)->db !== 'testing') {
    throw new LogicException('Expected an isolated MySQL testing connection.');
}

echo DB::selectOne('SELECT CONNECTION_ID() AS id')->id, PHP_EOL;

try {
    app(CreateReservation::class)->handle(User::findOrFail($argv[1]), (int) $argv[2], new Stay($argv[3], $argv[4], 1));
    echo 'confirmed';
} catch (ValidationException $exception) {
    if (! isset($exception->errors()['room_id'])) {
        throw $exception;
    }
    echo 'conflict';
}
