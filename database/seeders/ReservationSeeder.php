<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = [];

        $students = [
            '5240311001',
            '5240311002',
            '5240311003',
            '5240311004'
        ];

        for ($i = 1; $i <= 20; $i++) {

            $student = $students[array_rand($students)];

            $tableId = rand(1,20);

            $last3 = substr($student,-3);

            $code = 'R'
                . str_pad($i,3,'0',STR_PAD_LEFT)
                . str_pad($tableId,3,'0',STR_PAD_LEFT)
                . $last3;

            $reservedAt = now()->subMinutes(rand(30, 1440));

            $reservations[] = [
                'reservation_code' => $code,
                'reservation_status' => 'completed',
                'reserved_at' => $reservedAt,
                'expired_at' => $reservedAt->copy()->addMinutes(5),
                'check_in_at' => $reservedAt->copy()->addMinutes(rand(1,4)),
                'check_out_at' => $reservedAt->copy()->addMinutes(rand(30,90)),
                'table_id' => $tableId,
                'reserved_by' => $student,
                'created_at' => $reservedAt,
                'updated_at' => $reservedAt,
            ];

        }

        DB::table('reservations')->insert($reservations);

    }
}
