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

        User::factory()->create([
            'name' => 'Tester',
            'email' => 'test@example.com',
            'password' => bcrypt('tester'), // เพิ่ม password ให้เข้าได้จริง
        ]);

        // สร้าง user admin
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin'), // รหัสผ่านสำหรับ admin
            'role' => 'admin', // กำหนด role เป็น admin
        ]);
    }
}
