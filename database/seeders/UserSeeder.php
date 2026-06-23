<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before running UserSeeder.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name'              => 'Admin JDIH',
                'password'          => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
