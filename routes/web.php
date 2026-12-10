<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Guest\CatalogController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Pendaki\BookingController as PendakiBooking;
use App\Http\Controllers\Pendaki\CancellationController as PendakiCancellation;
use App\Http\Controllers\Pendaki\DashboardController as PendakiDashboard;
use App\Http\Controllers\Pendaki\PaymentController as PendakiPayment;
use App\Http\Controllers\Pendaki\RentalController as PendakiRental;
use App\Http\Controllers\Pengelola\BookingController as PengelolaBooking;
use App\Http\Controllers\Pengelola\CancellationController;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboard;
use App\Http\Controllers\Pengelola\GearController;
use App\Http\Controllers\Pengelola\GearReturnController;
use App\Http\Controllers\Pengelola\MountainController;
use App\Http\Controllers\Pengelola\PaymentController as PengelolaPayment;
use App\Http\Controllers\Pengelola\RentalController as PengelolaRental;
use App\Http\Controllers\Pengelola\ReportController;
use App\Http\Controllers\Pengelola\TripController;
use Illuminate\Support\Facades\Route;

// Guest
Route::get('/', HomeController::class)->name('home');
Route::get('/trips', [CatalogController::class, 'trips'])->name('trips.index');
Route::get('/trips/{trip}', [CatalogController::class, 'trip'])->name('trips.show');
Route::get('/gunung', [CatalogController::class, 'mountains'])->name('mountains.index');
Route::get('/gunung/{mountain}', [CatalogController::class, 'mountain'])->name('mountains.show');
Route::get('/alat', [CatalogController::class, 'gears'])->name('gears.index');

// Auth
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->middleware(['guest', 'throttle:5,1']);
Route::get('/register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Pendaki
Route::prefix('pendaki')->name('pendaki.')->middleware(['auth', 'role:pendaki'])->group(function () {
    Route::get('/dashboard', PendakiDashboard::class)->name('dashboard');
    Route::resource('bookings', PendakiBooking::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/payments', [PendakiPayment::class, 'store'])->name('bookings.payments.store');
    Route::post('bookings/{booking}/cancellations', [PendakiCancellation::class, 'store'])->name('bookings.cancellations.store');
    Route::resource('rentals', PendakiRental::class)->only(['index', 'create', 'store', 'show']);
});

// Pengelola
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/dashboard', PengelolaDashboard::class)->name('dashboard');
    Route::resource('mountains', MountainController::class);
    Route::resource('trips', TripController::class);
    Route::resource('gears', GearController::class);
    Route::resource('bookings', PengelolaBooking::class)->only(['index', 'show']);
    Route::resource('payments', PengelolaPayment::class)->only(['index', 'update']);
    Route::resource('rentals', PengelolaRental::class)->only(['index', 'show', 'update']);
    Route::get('rentals/{rental}/return', [GearReturnController::class, 'create'])->name('rentals.return.create');
    Route::post('rentals/{rental}/return', [GearReturnController::class, 'store'])->name('rentals.return.store');
    Route::resource('cancellations', CancellationController::class)->only(['index', 'show', 'update']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
