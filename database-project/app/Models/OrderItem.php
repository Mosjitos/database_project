<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

     protected $fillable = [
        'order_id',
        'product_id',
        'price',
        'product_key_id',
        'quantity',

        
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productKey()
    {
        return $this->belongsTo(ProductKey::class, 'product_key_id');
    }
}