<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database aplikasi.
     */
    public function run(): void
    {
        // Kalau mau dummy user lain, bisa pakai User::factory()
        // \App\Models\User::factory(10)->create();

        $this->call([
            AdminUserSeeder::class,
        ]);
    }
}
