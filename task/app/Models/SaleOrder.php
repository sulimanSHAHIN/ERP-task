<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleOrder extends Model
{
    //
    protected $fillable = ['order_number', 'status'];
    public function lines()
{
    return $this->hasMany(SaleOrderLine::class);
}
}
