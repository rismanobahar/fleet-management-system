<?php

// use App\Http\Controllers\ProfileController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DriverController;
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

    // -- Vehicle Routes --

    // Route::resource('vehicles', VehicleController::class)->only(['index', 'store', 'create', 'edit', 'update', 'destroy']);

    // -- Driver Routes --

    Route::resource('drivers', DriverController::class)->only(['index', 'store', 'create', 'edit', 'update', 'destroy']);

    // -- Admin Routes --

    Route::resource('admins', AdminController::class);

    // -- Trip Request Routes --

    // 1. List all trip requests
    Route::get('/trips', [TripRequestController::class, 'index'])->name('trips.index');

    // 2. View a specific trip request
    Route::get('/trips/create', [TripRequestController::class, 'create'])->name('trips.create');

    // 3. View a specific trip request
    Route::get('/trips/{tripRequest}', [TripRequestController::class, 'show'])->name('trips.show');

    // 4. Store a new trip request
    Route::post('/trips', [TripRequestController::class, 'store'])->name('trips.store');

    // 5. Update an existing trip request
    Route::patch('/trips/{tripRequest}', [TripRequestController::class, 'update'])->name('trips.update');

    // 6. Delete a trip request
    Route::delete('/trips/{tripRequest}', [TripRequestController::class, 'destroy'])->name('trips.destroy');

    // 7. Approve a trip request
    Route::patch('/trips/{tripRequest}/approve', [TripRequestController::class, 'approve'])->name('trips.approve');

    // 8. Reject a trip request
    Route::patch('/trips/{tripRequest}/reject', [TripRequestController::class, 'reject'])->name('trips.reject');
});

/* Admin-only Vehicle Management Routes */      
Route::middleware(['auth', 'role:Admin'])->group(function (){
    // This creates all 7 CRUD routes (index, create, store, etc.)
    Route::resource('vehicles', VehicleController::class);
});

require __DIR__.'/auth.php';