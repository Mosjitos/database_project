<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ลบ user เดิมถ้ามี (กันซ้ำ)
        User::where('email', 'test@example.com')->delete();

        // สร้าง user ทดสอบ
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // เพิ่ม password ให้เข้าได้จริง
        ]);
    }
}
