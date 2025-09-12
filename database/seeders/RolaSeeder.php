<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rola')->insertOrIgnore([
            ['id' => 1, 'naziv' => 'admin'],
            ['id' => 2, 'naziv' => 'user'],
        ]);
    }
}

