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
            ['email' => 'admin@safebackup.local'],
            [
                'name' => 'Admin',
                'password' => Hash::make('SafeBackup@2026!'),
                'role' => 'admin',
            ]
        );
    }
}
