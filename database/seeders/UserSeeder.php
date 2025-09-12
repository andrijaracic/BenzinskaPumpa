<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Obični korisnici
        User::factory()->count(5)->create([
            'rola_id' => 2
        ]);

        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@raf.rs',
            'password' => Hash::make('123'),
            'rola_id' => 1
        ]);
    }
}

