<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(['email' => 'admin@safebackup.local'],
            ['name' => 'Administrateur', 'password' => 'Admin@2026', 'role' => 'admin']);
    }
}
