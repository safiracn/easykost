<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Seeker\DashboardController as SeekerDashboardController;
use App\Http\Controllers\Seeker\BookingController as SeekerBookingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kost/{kost}', [HomeController::class, 'show'])->name('kost.show');

use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\KostController;
use App\Http\Controllers\Owner\BookingController;

Route::middleware(['auth', 'verified', 'role:pemilik'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kosts', KostController::class);
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/update-status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});

Route::middleware(['auth', 'verified', 'role:pencari'])->prefix('seeker')->name('seeker.')->group(function () {
    Route::get('/dashboard', [SeekerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/booking/{kost}', [SeekerBookingController::class, 'store'])->name('booking.store');
    Route::delete('/booking/{booking}', [SeekerBookingController::class, 'destroy'])->name('booking.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
