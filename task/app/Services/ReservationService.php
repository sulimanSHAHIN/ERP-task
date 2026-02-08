<?php

namespace App\Services;

use App\Models\SaleOrder;
use App\Models\StockQuant;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function reserveOrder(SaleOrder $order)
    {
        return DB::transaction(function () use ($order) {
            // تحميل العلاقات مجدداً للتأكد من أننا نعمل على أحدث بيانات
            $order->load('lines');
            $backorderLines = [];

            foreach ($order->lines as $line) {
                // استخدام lockForUpdate لمنع الـ Race Condition
                $stock = StockQuant::where('product_id', $line->product_id)
                    ->lockForUpdate()
                    ->first();

                $availableQty = $stock ? $stock->quantity : 0;
                $requestedQty = $line->quantity;

                if ($availableQty >= $requestedQty) {
                    // الحالة: توفر كامل
                    $line->update(['reserved_quantity' => $requestedQty]);
                    $stock->decrement('quantity', $requestedQty);
                } else {
                    // الحالة: توفر جزئي أو معدوم
                    $line->update(['reserved_quantity' => $availableQty]);

                    if ($stock && $availableQty > 0) {
                        $stock->update(['quantity' => 0]);
                    }

                    $remainingQty = $requestedQty - $availableQty;
                    $backorderLines[] = [
                        'product_id' => $line->product_id,
                        'quantity' => $remainingQty,
                        'reserved_quantity' => 0
                    ];
                }
            }

            // إنشاء الـ Backorder إذا وجد عجز
            if (!empty($backorderLines)) {
                $this->createBackorder($order, $backorderLines);
            }

            // تحديث حالة الطلب الأصلي
            $order->update(['status' => 'confirmed']);

            // سطر السحر: إعادة تحميل البيانات من قاعدة البيانات بعد التعديل
            // لكي يراها الـ Controller والـ Vue محدثة
            return $order->refresh()->load('lines.product');
        });
    }

    private function createBackorder(SaleOrder $originalOrder, array $lines)
    {
        $backorder = SaleOrder::create([
            'order_number' => $originalOrder->order_number . '-B' . rand(10, 99), // إضافة رقم عشوائي لتجنب تكرار الاسم
            'status' => 'backorder'
        ]);

        foreach ($lines as $lineData) {
            $backorder->lines()->create($lineData);
        }
    }
}
