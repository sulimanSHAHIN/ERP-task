<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{



    // داخل App\Models\Product.php
    protected $fillable = ['name', 'sku'];
    public function stock()
{
    return $this->hasOne(StockQuant::class);
}
}
