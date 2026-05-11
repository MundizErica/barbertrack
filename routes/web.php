<?php
 
use App\Http\Controllers\HaircutController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
 
// ── Public routes (no login needed) ──────────────────
Route::get('/book',  [ReservationController::class, 'bookingForm'])->name('book');
Route::post('/book', [ReservationController::class, 'store'])->name('book.store');
 
// ── Admin routes (login required) ─────────────────────
Route::middleware('auth')->group(function () {
 
    Route::get('/', [HaircutController::class, 'index'])->name('home');
 
    // Haircut logging
    Route::post('/haircuts',
        [HaircutController::class, 'store'])->name('haircuts.store');
    Route::delete('/haircuts/{id}',
        [HaircutController::class, 'destroy'])->name('haircuts.destroy');
    Route::post('/reset-day',
        [HaircutController::class, 'resetDay'])->name('haircuts.resetDay');
    Route::post('/reset-all',
        [HaircutController::class, 'resetAll'])->name('haircuts.resetAll');
 
    // Settings
    Route::post('/settings',
        [HaircutController::class, 'updateSettings'])->name('settings.update');
 
    // Reservation actions
    Route::post('/reservations/{id}/confirm',
        [ReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::post('/reservations/{id}/done',
        [ReservationController::class, 'done'])->name('reservations.done');
    Route::post('/reservations/{id}/cancel',
        [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::delete('/reservations/{id}',
        [ReservationController::class, 'destroy'])->name('reservations.destroy');
 
});
 
// Breeze auth routes (login, logout, register)
require __DIR__.'/auth.php';
