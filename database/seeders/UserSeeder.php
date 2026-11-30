<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Administrator
        User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Alexander Vance',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // 2. Logistics Operator
        User::firstOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Elena Rostova',
                'password' => Hash::make('password'),
                'role' => UserRole::OPERATOR,
                'email_verified_at' => now(),
            ]
        );

        // 3. Customer 1 (Primary Customer Account)
        User::firstOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'Acme Global Imports Inc.',
                'password' => Hash::make('password'),
                'role' => UserRole::CUSTOMER,
                'email_verified_at' => now(),
            ]
        );

        // 4. Customer 2 (For multi-tenant isolation testing)
        User::firstOrCreate(
            ['email' => 'customer2@cargotrace.com'],
            [
                'name' => 'Nordic Pacific Trading Co.',
                'password' => Hash::make('password'),
                'role' => UserRole::CUSTOMER,
                'email_verified_at' => now(),
            ]
        );
    }
}
