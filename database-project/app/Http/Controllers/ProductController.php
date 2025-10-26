<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <-- IMPORTANT: Import your Product/Game model
use Illuminate\View\View;

class ProductController extends Controller
{
    // แสดงสินค้าทั้งหมด
    public function index(): View
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    // ค้นหาสินค้า
    public function search(Request $request): View
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back();
        }

        $products = Product::where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        return view('search-results', compact('products', 'query'));
    }

    public function show($id)
    {
        $product = Product::with(['discount', 'productKeys'])->findOrFail($id);

        // คำนวณราคาหลังลด
        $discountPercent = $product->discount ? $product->discount->discount_percent : 0;
        $discountedPrice = $product->price * (1 - $discountPercent / 100);

        return view('product-detail', compact('product', 'discountedPrice', 'discountPercent'));
    }


}