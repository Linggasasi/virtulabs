<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'email' => 'admin@virtulabs.test',
        ]);

        $admin->name = 'Admin VirtuLabs';
        $admin->password = 'password';
        $admin->email_verified_at ??= now();
        $admin->role = UserRole::Administrator;
        $admin->save();
    }
}
