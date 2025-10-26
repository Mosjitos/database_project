<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'discount_id',
        'price',
        'platform',
        'image_url',
        'stock',
    ];

    /**
     * Get available keys count
     */
    public function getAvailableKeysCountAttribute()
    {
        return $this->productKeys()->where('is_used', false)->count();
    }

    /**
     * Stock = Available keys - Reserved keys (assigned but not used)
     */
    public function getStockAttribute($value)
    {
        // ถ้ามี product keys ให้นับจาก available keys
        if ($this->productKeys()->count() > 0) {
            // นับ keys ที่ยังไม่ถูก assign
            return $this->productKeys()
                ->whereNull('assigned_to_order_item_id')
                ->where('is_used', false)
                ->count();
        }
        
        // ถ้าไม่มี keys ให้ใช้ค่า stock ปกติ
        return $value;
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function productKeys()
    {
        return $this->hasMany(ProductKey::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}