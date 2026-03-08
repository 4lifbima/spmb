<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@spmb.test'],
            [
                'name' => 'Admin SPMB',
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        if (method_exists($user, 'assignRole')) {
            $user->assignRole('super-admin');
        }
    }
}
