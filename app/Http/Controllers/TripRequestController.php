<?php

namespace App\Http\Controllers;

use App\Models\TripRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TripRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $trips = Auth::user()->tripsRequested()
        //     ->with(['driver', 'vehicle']) // Eager load driver and vehicle relationships
        //     ->latest('created_at') // Order by latest created_at
        //     ->get();
        //     // Send data to the React component named 'Trips/Index'
        //     return Inertia::render('Trips/Index', [
                
        //     'trips' => $trips
        // ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $trips = $user->tripsRequested()
        ->with(['driver', 'car'])
        ->latest('created_at')
        ->get();

        return Inertia::render('Trips/Index', [
            'trips' => $trips
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Trips/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation (Backend Security)
        // Its ensuring that the data being submitted meets the required criteria before touching the database.
        $validated = $request->validate([
            'start_date_time' => 'required|date|after:now',
            'end_date_time' => 'required|date|after:start_date_time',
            'reason' => 'required|string|max:255',
            'destination_from' => 'required|string|max:255',
            'destination_to' => 'required|string|max:255',
            'additional_notes' => 'nullable|string',
        ]);

        // 2. Data Preparation
        // We automatically assign the 'staff_id' to the currently logged-in user.
        // We DO NOT let the user send 'staff_id' from the frontend (Security).
        $validated['staff_id'] = Auth::id();
        $validated['trip_status'] = 'WAITING';
        $validated['approver_approval_status'] = 'PENDING';

        // 3. Save to Database
        TripRequest::create($validated);

        // 4. Redirect back to the trips list with a success message
        return to_route('trips.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
