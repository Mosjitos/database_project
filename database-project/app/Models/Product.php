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
     * Get stock from available keys automatically
     */
    public function getStockAttribute($value)
    {
        // ถ้ามี product keys ให้ใช้จำนวน available keys เป็น stock
        $keysCount = $this->productKeys()->count();
        
        if ($keysCount > 0) {
            return $this->productKeys()->where('is_used', false)->count();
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