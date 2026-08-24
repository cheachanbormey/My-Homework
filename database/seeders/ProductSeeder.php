<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 50; $i++) {
            DB::table('products')->insert([
                'name' => $faker->words(2, true),
                'price' => $faker->numberBetween(10, 1000),
                'stock' => $faker->numberBetween(1, 200),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
