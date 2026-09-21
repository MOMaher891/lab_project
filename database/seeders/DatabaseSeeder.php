<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'Admin']);
        $receptionistRole = Role::create(['name' => 'Receptionist']);

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@alrahman.com'],
            [
                'name' => 'Admin Doctor',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        // Create Receptionist User
        $receptionist = User::firstOrCreate(
            ['email' => 'reception@alrahman.com'],
            [
                'name' => 'Front Desk',
                'password' => Hash::make('password'),
            ]
        );
        $receptionist->assignRole($receptionistRole);

        // Seed test reference ranges, standard units, and panel parameters
        $this->call(TestReferenceRangeSeeder::class);
    }
}
