<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockQuant extends Model
{
    use HasFactory;

    // اسم الجدول في قاعدة البيانات (تأكد أنه مطابق لما في الـ Migration)
    protected $table = 'stock_quants';

    // السماح بتعبئة الحقول (Mass Assignment)
    protected $fillable = ['product_id', 'quantity'];

    /**
     * العلاقة مع موديل المنتج
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
