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