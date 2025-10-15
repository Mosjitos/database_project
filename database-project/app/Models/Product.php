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
    ];

    protected $attributes = [
        'status' => 'active',
    ];
}
