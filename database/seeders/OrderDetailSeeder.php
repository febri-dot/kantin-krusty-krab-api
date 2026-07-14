<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderDetailSeeder extends Seeder
{
    public function run(): void
    {
        $details = [];

        $orders = DB::table('orders')->get();

        $menus = DB::table('menus')->get();

        foreach ($orders as $order) {

            $selectedMenus = $menus->random(2);

            $total = 0;

            foreach ($selectedMenus as $menu) {

                $qty = rand(1,3);

                $details[] = [

                    'quantity' => $qty,

                    'menu_code' => $menu->menu_code,

                    'order_id' => $order->id,

                    'created_at' => now(),

                    'updated_at' => now(),

                ];

                $total += $menu->price * $qty;

            }

            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'total_price' => $total
                ]);

        }

        DB::table('order_details')->insert($details);
    }
}
