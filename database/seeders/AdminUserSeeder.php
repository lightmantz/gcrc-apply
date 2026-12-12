<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin',  'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@gabriellacentre.or.tz'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('ChangeMe123!'),
            ]
        );
        $admin->assignRole($adminRole);
    }
}