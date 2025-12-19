<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Hardcode the Admin user as the system owner
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Admin 1',
            'username' => '00000001',
            'email' => 'admin1@localhost',
            'password' => Hash::make('12345678'), // Default password
            'role' => 'Admin',
        ]);

        User::factory()->create([
            'name' => 'Staff 1',
            'username' => '00000011',
            'email' => 'staff1@localhost',
            'password' => Hash::make('12345678'), // Default password
            'role' => 'Staff',
        ]);

        User::factory()->create([
            'name' => 'Approver 1',
            'username' => '00000021',
            'email' => 'approver1@localhost',
            'password' => Hash::make('12345678'), // Default password
            'role' => 'Approver',
        ]);

        User::factory()->create([
            'name' => 'Driver 1',
            'username' => '00000031',
            'email' => 'driver1@localhost',
            'password' => Hash::make('12345678'), // Default password
            'role' => 'Driver',
        ]);
    }
}
