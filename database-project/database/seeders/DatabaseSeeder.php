<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ เรียก seeder ทั้งหมดตามลำดับ
        $this->call([
            UserSeeder::class,
            DiscountSeeder::class,
            ProductSeeder::class,
            ProductKeySeeder::class, 
        ]);
    }
}
