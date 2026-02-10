<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Create Super Admin role if it doesn't exist
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if (!$superAdminRole) {
            $superAdminRole = Role::create([
                'name' => 'Super Admin',
                'guard_name' => 'web'
            ]);
        }

        // Create admin user if it doesn't exist
        $adminUser = User::where('email', 'admin@school.com')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'admin@school.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'status' => 1,
            ]);
            
            $adminUser->assignRole('Super Admin');
        }

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@school.com');
        $this->command->info('Password: admin123');
    }
}
