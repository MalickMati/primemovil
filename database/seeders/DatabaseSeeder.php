<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@primemovil.es'],
            [
                'name' => 'Super Admin PrimeMovil',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'company_id' => null,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'auditor@primemovil.es'],
            [
                'name' => 'Auditor del Sistema',
                'password' => Hash::make('password'),
                'role' => 'auditor',
                'company_id' => null,
                'is_active' => true,
            ]
        );
    }
}
