<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'A001',
                'name' => 'Administrator 1',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'A002',
                'name' => 'Administrator 2',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'username' => 'S001',
                'name' => 'SpongeBob',
                'password' => Hash::make('seller123'),
                'role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'S002',
                'name' => 'Squidward',
                'password' => Hash::make('seller123'),
                'role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'S003',
                'name' => 'Mr. Krabs',
                'password' => Hash::make('seller123'),
                'role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'S004',
                'name' => 'Sandy',
                'password' => Hash::make('seller123'),
                'role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'username' => '5240311001',
                'name' => 'Febri',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => '5240311002',
                'name' => 'Andi',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => '5240311003',
                'name' => 'Budi',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => '5240311004',
                'name' => 'Citra',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
