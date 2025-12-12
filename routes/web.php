<?php

// use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TripRequestController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*Profile Management Routes where only the logged in and verified user can access these routes*/
Route::middleware(['auth', 'verified'])->group(function () {

    // -- Trip Request Routes --

    // 1. List all trip requests
    Route::get('/trips', [TripRequestController::class, 'index'])->name('trips.index');

    // 2. View a specific trip request
    Route::get('/trips/create', [TripRequestController::class, 'create'])->name('trips.create');

    // 3. Store a new trip request
    Route::post('/trips', [TripRequestController::class, 'store'])->name('trips.store');

    // 4. Cancel a trip request
    Route::delete('/trips/{tripRequest}', [TripRequestController::class, 'destroy'])->name('trips.destroy');
});

require __DIR__.'/auth.php';