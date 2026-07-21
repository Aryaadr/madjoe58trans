<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

// ============================================
// HOME / LANDING PAGE
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ============================================
// RENTAL INFORMATION PAGE (ABOUT)
// ============================================
Route::get('/about', function () {
    return view('information');
})->name('about');

// ============================================
// DASHBOARD USER
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ============================================
// PUBLIC CAR ROUTES
// ============================================
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// ============================================
// AUTH ROUTES (login required)
// ============================================
Route::middleware(['auth'])->group(function () {

    // ============================================
    // BOOKING ROUTES (User)
    // ============================================
    Route::get('/bookings/history', [BookingController::class, 'history'])
        ->name('bookings.history');

    Route::get('/bookings/invoice/{booking}', [BookingController::class, 'invoice'])
        ->name('bookings.invoice');

    Route::resource('bookings', BookingController::class);

    // ============================================
    // PROFILE ROUTES
    // ============================================
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ============================================
    // ADMIN ROUTES (with admin middleware)
    // ============================================
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

        // ============================================
        // ADMIN DASHBOARD
        // ============================================
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // ============================================
        // ADMIN CAR MANAGEMENT
        // ============================================
        Route::resource('cars', AdminCarController::class);

        // ============================================
        // ADMIN BOOKING MANAGEMENT
        // ============================================
        Route::resource('bookings', AdminBookingController::class);

        // ============================================
        // ADMIN USER MANAGEMENT
        // ============================================
        Route::resource('users', AdminUserController::class);
    });
});

// ============================================
// AUTH ROUTES (Laravel Breeze/Jetstream)
// ============================================
require __DIR__ . '/auth.php';
