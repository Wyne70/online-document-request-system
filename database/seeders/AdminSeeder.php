<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$email || !$password) {
            throw new RuntimeException(
                'ADMIN_NAME, ADMIN_EMAIL, and ADMIN_PASSWORD are required.'
            );
        }

        if (strlen($password) < 12) {
            throw new RuntimeException(
                'The administrator password must contain at least 12 characters.'
            );
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        if ($admin->role !== null && $admin->role !== 'admin') {
            throw new RuntimeException(
                'The configured administrator email belongs to a non-admin account.'
            );
        }

        $admin->forceFill([
            'role' => 'admin',
        ])->save();
    }
}
