<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\ProductKey;

class ProductKeySeeder extends Seeder
{
    public function run()
    {
        // 🔒 ปิด foreign key checks ชั่วคราว
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ProductKey::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ✅ ดึงสินค้าทั้งหมดจาก products
        $products = Product::all();

        // จำนวน key ที่ต้องการสร้างต่อสินค้า
        $keysPerProduct = 10;

        // 🔁 Loop ผ่านสินค้าทั้งหมด
        foreach ($products as $product) {
            for ($i = 0; $i < $keysPerProduct; $i++) {
                ProductKey::create([
                    'product_id' => $product->id,
                    // 🔑 สร้าง key code แบบสุ่ม (12 ตัวอักษร A–F, 0–9)
                    'key_code' => strtoupper(substr(md5(uniqid($product->id, true)), 0, 12)),
                    'is_used' => false,
                ]);
            }
        }

        // ✅ แสดงข้อความใน console (optional)
        $this->command->info("🎮 Seeded {$keysPerProduct} keys for each of {$products->count()} products.");
    }
}
