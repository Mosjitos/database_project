<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'key_code',
        'is_used',
        'assigned_to_order_item_id',
    ];

    protected $casts = [
        'is_used' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'assigned_to_order_item_id', 'id');
    }
}