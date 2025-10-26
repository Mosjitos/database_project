<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Discount;

class DiscountSeeder extends Seeder
{
    public function run()
    {
        // 🔒 ปิดการตรวจสอบ Foreign Key ชั่วคราว
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Discount::truncate(); // ล้างข้อมูลเก่า

        // ✅ เปิดกลับหลังทำเสร็จ
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // สร้างส่วนลดใหม่
        Discount::create(['discount_percent' => 10]);
        Discount::create(['discount_percent' => 20]);
        Discount::create(['discount_percent' => 35]);
        Discount::create(['discount_percent' => 50]);
        Discount::create(['discount_percent' => 75]);
        Discount::create(['discount_percent' => 99]);
    }
}
