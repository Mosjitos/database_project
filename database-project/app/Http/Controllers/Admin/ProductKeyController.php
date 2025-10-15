<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductKey;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductKeyController extends Controller
{
    // แสดงรายการ keys ของสินค้า
    public function index($productId)
    {
        $product = Product::findOrFail($productId);
        $keys = ProductKey::where('product_id', $productId)
            ->orderBy('id', 'desc')
            ->paginate(20);
        
        return view('admin.product-keys.index', compact('product', 'keys'));
    }

    // เพิ่ม key ใหม่
    public function store(Request $request, $productId)
    {
        $request->validate([
            'key_codes' => 'required|string',
        ]);

        $product = Product::findOrFail($productId);
        $codes = array_filter(
            array_map('trim', explode("\n", $request->key_codes))
        );

        $count = 0;
        foreach ($codes as $code) {
            if ($code && !ProductKey::where('key_code', $code)->exists()) {
                ProductKey::create([
                    'product_id' => $productId,
                    'key_code' => $code,
                    'is_used' => false,
                ]);
                $count++;
            }
        }

        return back()->with('success', "{$count} keys added successfully!");
    }

    // ลบ key
    public function destroy($id)
    {
        $key = ProductKey::findOrFail($id);
        $productId = $key->product_id;

        if ($key->is_used) {
            return back()->with('error', 'Cannot delete used key!');
        }

        $key->delete();

        return back()->with('success', 'Key deleted successfully!');
    }

    // ส่งออก keys ที่ยังไม่ใช้
    public function export($productId)
    {
        $product = Product::findOrFail($productId);
        $keys = ProductKey::where('product_id', $productId)
            ->where('is_used', false)
            ->get();

        $csv = "Product: {$product->name}\n";
        $csv .= "Generated: " . now()->format('Y-m-d H:i:s') . "\n\n";
        $csv .= "Key Code,Status\n";

        foreach ($keys as $key) {
            $csv .= "{$key->key_code},Available\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$product->name}_keys.csv\"",
        ]);
    }
}