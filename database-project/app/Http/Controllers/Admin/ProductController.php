<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductKey;
use App\Models\Discount;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // แสดงรายการสินค้า
    public function index()
    {
        $products = Product::with('discount')->orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    // เพิ่มสินค้าใหม่
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'platform' => 'nullable|string|max:255',
            'image_url' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'discount_id' => 'nullable|exists:discount,id',
        ]);

        Product::create($request->all());

        return back()->with('success', 'Product added successfully!');
    }

    // แสดงฟอร์มแก้ไข
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $discounts = Discount::all();
        return view('admin.products.edit', compact('product', 'discounts'));
    }

    // อัปเดตสินค้า
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'platform' => 'nullable|string|max:255',
            'image_url' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'discount_id' => 'nullable|exists:discount,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    // ลบสินค้า
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }
}