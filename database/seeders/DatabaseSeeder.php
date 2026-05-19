<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Roles
        $roles = [
            ['name' => 'Super Admin'],
            ['name' => 'Kasir'],
            ['name' => 'Kitchen'],
            ['name' => 'Owner'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate($role);
        }

        // Seed Super Admin User
        $superAdminRole = Role::where('name', 'Super Admin')->first();

        User::firstOrCreate(
            ['email' => 'admin@banggaga.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRole->id,
            ]
        );

        // Call Master Data Seeders
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            TableSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
