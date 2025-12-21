<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\NestedRules;
use Inertia\Inertia;

use function Symfony\Component\Clock\now;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::latest()->paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate Input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:Staff,Driver,Admin,Approver',
            // Optional for letting the admin set a password or auto-generate one
            'password' => ['required', Rules\Password::defaults()],
        ]);

        // 2. Create User
        $user = User::create([
            'name' => $request->name, // Name assignment
            'username' => $request->username, // Username assignment
            'email' => $request->email, // Email assignment
            'role' => $request->role, // Role assignment
            'password' => Hash::make($request->password), // Hash the password
            'driver_license_num' => $request->driver_license_num ?? null, // Nullable for non-drivers
        ]);

        // 3. (Optional) If they are a Driver, create the empty driver profile immediately
        if ($request->role === 'Driver') {
            Driver::create([
                'user_id' => $user->user_id,
                'license_number' => $request->driver_license_num ?? 'PENDING', 
                'status' => 'active',
                // 'license_expiry_date' => now()->addYear(), // Default to 1 year from now
            ]);
        }

        // 4. Redirect back to user list
        return to_route('admins.index');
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
