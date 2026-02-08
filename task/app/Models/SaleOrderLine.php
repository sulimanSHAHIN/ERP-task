<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleOrderLine extends Model
{
    //
    protected $fillable = ['sale_order_id', 'product_id', 'quantity', 'reserved_quantity'];
    public function product()
{
    return $this->belongsTo(Product::class);
}

public function saleOrder()
{
    return $this->belongsTo(SaleOrder::class);
}
}
