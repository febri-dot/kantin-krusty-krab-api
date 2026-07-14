<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [];

        $canteens = ['C001', 'C002', 'C003', 'C004'];

        $menuNames = [
            ['Krabby Patty', 'Double Patty', 'Cheese Burger', 'French Fries', 'Chicken Burger', 'Hot Dog', 'Cola', 'Orange Juice'],
            ['Chum Burger', 'Fish Burger', 'Chicken Rice', 'Fried Rice', 'Ice Tea', 'Lemon Tea', 'Mineral Water', 'Coffee'],
            ['Chicken Katsu', 'Beef Teriyaki', 'Ramen', 'Udon', 'Green Tea', 'Milk Tea', 'Thai Tea', 'Milo'],
            ['Nasi Goreng', 'Mie Goreng', 'Bakso', 'Soto Ayam', 'Es Jeruk', 'Es Teh', 'Cappuccino', 'Chocolate']
        ];

        foreach ($canteens as $i => $canteen) {

            for ($j = 1; $j <= 8; $j++) {

                $menus[] = [
                    'menu_code' => $canteen . 'M' . str_pad($j, 3, '0', STR_PAD_LEFT),
                    'menu_name' => $menuNames[$i][$j - 1],
                    'category' => $j <= 4 ? 'food' : 'beverage',
                    'image' => 'default.png',
                    'price' => rand(10000, 35000),
                    'stock' => rand(20, 50),
                    'reserved_stock' => 0,
                    'daily_reset_stock' => true,
                    'canteen_code' => $canteen,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('menus')->insert($menus);
    }
}
