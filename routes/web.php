<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomCatalogController;
use App\Http\Controllers\SessionController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [RoomCatalogController::class, 'index'])->name('home');
Route::get('/rooms', [RoomCatalogController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{roomType}', [RoomCatalogController::class, 'show'])->name('rooms.show');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1,login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1,register');
});

Route::middleware('auth')->group(function () {
    Route::view('/account', 'account')->name('account');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/rooms/{room}/reserve', [ReservationController::class, 'create'])->name('reservations.create');
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])
        ->can('view', 'reservation')->name('reservations.show');
    Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->can('cancel', 'reservation')->name('reservations.cancel');

    Route::prefix('admin')->middleware('can:accessAdmin,'.User::class)->group(function () {
        Route::get('/', DashboardController::class)->name('admin');
        Route::name('admin.')->group(function () {
            Route::resource('customers', CustomerController::class)->only(['index', 'show', 'update']);
            Route::get('customers/{customer}/reservations/create', [AdminReservationController::class, 'create'])->name('reservations.create');
            Route::post('customers/{customer}/reservations', [AdminReservationController::class, 'store'])->name('reservations.store');
            Route::resource('reservations', AdminReservationController::class)->only(['index', 'show']);
            Route::patch('reservations/{reservation}/check-in', [AdminReservationController::class, 'checkIn'])->name('reservations.check-in');
            Route::patch('reservations/{reservation}/check-out', [AdminReservationController::class, 'checkOut'])->name('reservations.check-out');
            Route::patch('reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
            Route::resource('room-types', RoomTypeController::class)->except('show');
            Route::resource('rooms', RoomController::class)->except('show');
        });
    });
});
