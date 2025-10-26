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
                $keyCode = $this->generateUniqueKey();
                
                // ตรวจสอบว่า key ซ้ำหรือไม่
                while (ProductKey::where('key_code', $keyCode)->exists()) {
                    $keyCode = $this->generateUniqueKey();
                }
                
                ProductKey::create([
                    'product_id' => $product->id,
                    'key_code' => $keyCode,
                    'is_used' => false,
                ]);
            }
            
            // 📦 อัพเดท stock ของสินค้า
            $product->stock = ProductKey::where('product_id', $product->id)
                ->where('is_used', false)
                ->count();
            $product->save();
            
            $this->command->info("✅ Generated {$keysPerProduct} keys for: {$product->name}");
        }

        // ✅ แสดงข้อความสรุป
        $totalKeys = ProductKey::count();
        $this->command->info("🎮 Total: {$totalKeys} keys generated for {$products->count()} products.");
    }
    
    /**
     * สร้าง key code ในรูปแบบ: XXXX-XXXX-XXXX-XXXX
     * เหมือนกับใน ProductKeyController
     */
    private function generateUniqueKey()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $parts = [];
        
        for ($i = 0; $i < 4; $i++) {
            $part = '';
            for ($j = 0; $j < 4; $j++) {
                $part .= $characters[rand(0, strlen($characters) - 1)];
            }
            $parts[] = $part;
        }
        
        return implode('-', $parts);
    }
}