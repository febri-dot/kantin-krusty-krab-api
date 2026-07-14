<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [];

        $orders = DB::table('orders')->get();

        foreach ($orders as $order) {

            $payments[] = [

                'method' => rand(0,1) ? 'cash' : 'qris',

                'status' => rand(0,1)
                    ? 'paid'
                    : 'pending_confirmation',

                'paid_at' => now()->subMinutes(rand(1,60)),

                'order_id' => $order->id,

                'created_at' => now(),

                'updated_at' => now(),

            ];

        }

        DB::table('payments')->insert($payments);
    }
}
