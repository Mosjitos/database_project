<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // เพิ่มข้อมูลหลายๆ Product
        Product::create([
            'name' => 'Elden Ring',
            'description' => 'Open-world action RPG',
            'price' => 1599,
            'platform' => 'PS5',
            'image_url' => 'elden_ring.jpg',
            'stock' => 100,
        ]);

        Product::create([
            'name' => 'Cyberpunk 2077',
            'description' => 'Sci-fi RPG game',
            'price' => 1399,
            'platform' => 'PC',
            'image_url' => 'cyberpunk_2077.jpg',
            'stock' => 50,
        ]);

        // เพิ่มข้อมูลสินค้าตัวอื่นๆ ตามต้องการ
        Product::create([
            'name' => 'Baldur’s Gate 3',
            'description' => 'Role-playing video game',
            'price' => 1799,
            'platform' => 'PC',
            'image_url' => 'baldur_gate_3.jpg',
            'stock' => 30,
        ]);

        // เพิ่มข้อมูลสินค้าตัวอื่นๆ
    }
}
