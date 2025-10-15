<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $table = 'discount';
    protected $fillable = ['discount_percent'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}