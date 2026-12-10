<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BakingClassController;
use App\Http\Controllers\Admin\ScheduleController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Guests only: logged-in users are redirected away from these pages
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin area: must be logged in AND be an admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::resource('classes', BakingClassController::class)
        ->parameters(['classes' => 'bakingClass']);
    Route::resource('schedules', ScheduleController::class)->except('show');
});