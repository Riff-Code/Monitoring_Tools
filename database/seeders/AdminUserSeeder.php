<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        if (! User::where('email', 'admin@ticketing.local')->exists()) {
            User::create([
                'name'         => 'Super Admin',
                'email'        => 'admin@ifg.id',
                'role'         => 'admin',
                'phone_number' => '6289516294021',
                'password'     => Hash::make('Admin123!'),
            ]);
        }

        // Engineer
        if (! User::where('email', 'engineer@ticketing.local')->exists()) {
            User::create([
                'name'         => 'Engineer One',
                'email'        => 'engineer@ifg.id',
                'role'         => 'engineer',
                'phone_number' => '6282222222222',
                'password'     => Hash::make('Engineer123!'),
            ]);
        }

        // Requester
        if (! User::where('email', 'requester@ticketing.local')->exists()) {
            User::create([
                'name'         => 'Requester One',
                'email'        => 'requester@ifg.id',
                'role'         => 'requester',
                'phone_number' => '6283333333333',
                'password'     => Hash::make('Requester123!'),
            ]);
        }
    }
}
