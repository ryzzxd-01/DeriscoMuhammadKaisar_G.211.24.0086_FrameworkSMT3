<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat / update user admin dengan password yang jelas
        User::updateOrCreate(
            ['username' => 'admin'], // kolom yang ada di tabel users
            [
                'username' => 'admin',
                'password' => bcrypt('admin123'), // password login
            ]
        );
    }
}
