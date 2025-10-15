<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // แสดงรายการสินค้าใน admin
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    // เพิ่มสินค้าใหม่
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'platform' => 'nullable|string|max:255',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products')->with('success', 'Product added successfully!');
    }

    // ลบสินค้า
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }
}
