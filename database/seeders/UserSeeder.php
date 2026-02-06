<?php

namespace Database\Seeders;

use App\Models\User;
use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create super admin role
        $role = Utils::createRole();

        // Create super admin user
        $user = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('admin'),
            'email_verified_at' => now(),
        ]);

        // Assign role to user
        $user->assignRole($role);

        // Sync all permissions to the role
        $role->syncPermissions(\Spatie\Permission\Models\Permission::pluck('id'));
    }
}
