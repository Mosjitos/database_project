<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // 🧱 แสดงหน้าจัดการสินค้า
    public function products()
    {
        // Mockup สินค้าทดลอง (ต่อ DB ทีหลังได้)
        $products = [
            [
                'id' => 1,
                'name' => 'Elden Ring',
                'price' => 59.99,
                'platform' => 'Steam',
                'stock' => 12,
                'status' => 'active',
            ],
            [
                'id' => 2,
                'name' => 'Hades II',
                'price' => 29.99,
                'platform' => 'Epic Games',
                'stock' => 5,
                'status' => 'active',
            ],
            [
                'id' => 3,
                'name' => 'Cyberpunk 2077',
                'price' => 39.99,
                'platform' => 'GOG',
                'stock' => 0,
                'status' => 'out of stock',
            ],
        ];

        return view('admin.products', compact('products'));
    }
}
