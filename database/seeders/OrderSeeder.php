<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [];

        $reservations = DB::table('reservations')->pluck('reservation_code');

        foreach ($reservations as $reservation) {

            $orders[] = [

                'total_price' => 0,

                'order_status' => 'draft',

                'reservation_code' => $reservation,

                'created_at' => now(),

                'updated_at' => now(),

            ];

        }

        DB::table('orders')->insert($orders);
    }
}
