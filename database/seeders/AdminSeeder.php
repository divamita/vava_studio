<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD belum diisi di .env, admin tidak dibuat.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = env('ADMIN_NAME', 'Admin');
        $admin->password = $password;
        $admin->role = 'admin';
        $admin->email_verified_at ??= now();
        $admin->save();
    }
}
