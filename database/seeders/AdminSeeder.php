<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@school.test')],
            [
                'name' => 'School Admin',
                'password' => env('ADMIN_PASSWORD', 'password'),
                'is_active' => true,
            ]
        );

        $admin->assignRole(RoleName::Admin->value);
    }
}