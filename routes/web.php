<?php

use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1,login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1,register');
});

Route::middleware('auth')->group(function () {
    Route::view('/account', 'account')->name('account');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->middleware('can:accessAdmin,'.User::class)->group(function () {
        Route::view('/', 'admin')->name('admin');
        Route::name('admin.')->group(function () {
            Route::resource('room-types', RoomTypeController::class)->except('show');
            Route::resource('rooms', RoomController::class)->except('show');
        });
    });
});
