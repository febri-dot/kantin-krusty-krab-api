<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [];

        for ($i = 1; $i <= 20; $i++) {

            $tables[] = [
                'capacity' => rand(2,6),
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];

        }

        DB::table('tables')->insert($tables);
    }
}
