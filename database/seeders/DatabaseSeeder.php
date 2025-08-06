<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Normal kullanıcı
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // şifre: password
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Admin kullanıcı
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'), // şifre: admin123
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin ve normal kullanıcı oluşturuldu.');
    }
}