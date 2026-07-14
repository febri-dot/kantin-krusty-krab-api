<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CanteenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('canteens')->insert([
            [
                'canteen_code'=>'C001',
                'name'=>'Krusty Krab',
                'status'=>'opened',
                'seller_code'=>'S001',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'canteen_code'=>'C002',
                'name'=>'Chum Bucket',
                'status'=>'opened',
                'seller_code'=>'S002',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'canteen_code'=>'C003',
                'name'=>'Kelp Cafe',
                'status'=>'opened',
                'seller_code'=>'S003',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'canteen_code'=>'C004',
                'name'=>'Jellyfish Kitchen',
                'status'=>'opened',
                'seller_code'=>'S004',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ]);
    }
}
