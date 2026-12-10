<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\CatalogController;
use App\Http\Controllers\Pendaki\DashboardController as PendakiDashboard;
use App\Http\Controllers\Pendaki\BookingController as PendakiBooking;
use App\Http\Controllers\Pendaki\PaymentController as PendakiPayment;
use App\Http\Controllers\Pendaki\RentalController as PendakiRental;
use App\Http\Controllers\Pengelola\DashboardCOntroller as PengelolaDashboard;
use App\Http\Controllers\Pengelola\MountainController;
use App\Http\Controllers\Pengelola\TripController;
use App\Http\Controllers\Pengelola\GearController;
use App\Http\Controllers\Pengelola\BookingController as PengelolaBooking;
use App\Http\Controllers\Pengelola\PaymentController as PengelolaPayment;
use App\Http\Controllers\Pengelola\RentalController as PengelolaRental;
use App\Http\Controllers\Pengelola\CancellationController;
use App\Http\Controllers\Pengelola\ReportController;
use Illuminate\Support\Facades\Route;

// ----- Guest -----
Route::get('/', HomeController::class)->name('home');
Route::get('/trips', [CatalogController::class, 'trips'])->name('trips');
Route::get('/trips/{trip}', [CatalogController::class, 'trip'])->name('trips.show');
Route::get('/gunung', [CatalogController::class, 'mountains'])->name('mountains');
Route::get('/gunung/{mountain}', [CatalogController::class, 'mountain'])->name('mountains.show');
Route::get('/alat', [CatalogController::class, 'gears'])->name('gears');

// ----- Auth -----
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->middleware('guest');
Route::get('/register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest');
Route::delete('/logout', [LoginController::class, 'destroy'])->name('logout');

// ----- Pendaki -----
Route::prefix('pendaki')->name('pendaki.')->middleware(['auth', 'role:pendaki'])->group(function () {
    Route::get('/dashboard', PendakiDashboard::class)->name('dashboard');
    Route::resource('bookings', PendakiBooking::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/payments', [PendakiPayment::class, 'store'])
        ->name('bookings.payments.store');
    Route::resource('rentals', PendakiRental::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/cancellations', [\App\Http\Controllers\Pendaki\CancellationController::class, 'store'])
        ->name('bookings.cancellations.store');
});

// ----- Pengelola -----
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/dashboard', PengelolaDashboard::class)->name('dashboard');
    Route::resource('mountains', MountainController::class);
    Route::resource('trips', TripController::class);
    Route::resource('gears', GearController::class);
    Route::resource('bookings', PengelolaBooking::class)->only(['index', 'show']);
    Route::resource('payments', PengelolaPayment::class)->only(['index', 'show', 'update']);
    Route::resource('rentals', PengelolaRental::class)->only(['index', 'show', 'update']);
    Route::resource('cancellations', CancellationController::class)->only(['index', 'show', 'update']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
