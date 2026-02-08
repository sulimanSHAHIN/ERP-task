<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockQuant;
use App\Models\SaleOrder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء مستخدم افتراضي لتسهيل تسجيل الدخول
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        // 2. مصفوفة بالمنتجات المقترحة
        $productsData = [
            ['name' => 'Office Desk', 'sku' => 'OF-DSK-01', 'stock' => 15],
            ['name' => 'Gaming Chair', 'sku' => 'GM-CHR-02', 'stock' => 3], // كمية قليلة للاختبار
            ['name' => 'Monitor 24 inch', 'sku' => 'MN-24-03', 'stock' => 20],
            ['name' => 'Mechanical Keyboard', 'sku' => 'KB-MC-04', 'stock' => 0], // مخزون صفر للاختبار
            ['name' => 'Wireless Mouse', 'sku' => 'MS-WL-05', 'stock' => 50],
            ['name' => 'USB-C Hub', 'sku' => 'HB-UC-06', 'stock' => 12],
            ['name' => 'Laptop Stand', 'sku' => 'LP-ST-07', 'stock' => 8],
            ['name' => 'LED Desk Lamp', 'sku' => 'LM-DS-08', 'stock' => 5],
            ['name' => 'Webcam 1080p', 'sku' => 'WC-HD-09', 'stock' => 2],
            ['name' => 'External HDD 1TB', 'sku' => 'HD-1T-10', 'stock' => 10],
        ];

        $createdProducts = [];

        foreach ($productsData as $data) {
            $product = Product::create([
                'name' => $data['name'],
                'sku' => $data['sku']
            ]);

            StockQuant::create([
                'product_id' => $product->id,
                'quantity' => $data['stock']
            ]);

            $createdProducts[] = $product;
        }

        // 3. إنشاء عدة طلبات بيع (Sale Orders) بسيناريوهات مختلفة

        // الطلب الأول: كميات متوفرة بالكامل
        $order1 = SaleOrder::create(['order_number' => 'SO-001', 'status' => 'draft']);
        $order1->lines()->create(['product_id' => $createdProducts[0]->id, 'quantity' => 5, 'reserved_quantity' => 0]); // طلب 5 من 15

        // الطلب الثاني: كمية غير كافية (سيؤدي لـ Backorder جزئي)
        $order2 = SaleOrder::create(['order_number' => 'SO-002', 'status' => 'draft']);
        $order2->lines()->create(['product_id' => $createdProducts[1]->id, 'quantity' => 10, 'reserved_quantity' => 0]); // طلب 10 والمتوفر 3

        // الطلب الثالث: منتج غير متوفر نهائياً (سيؤدي لـ Backorder كامل)
        $order3 = SaleOrder::create(['order_number' => 'SO-003', 'status' => 'draft']);
        $order3->lines()->create(['product_id' => $createdProducts[3]->id, 'quantity' => 5, 'reserved_quantity' => 0]); // طلب 5 والمتوفر 0

        // الطلب الرابع: طلب لمنتجات متعددة في نفس الطلب
        $order4 = SaleOrder::create(['order_number' => 'SO-004', 'status' => 'draft']);
        $order4->lines()->create(['product_id' => $createdProducts[4]->id, 'quantity' => 2, 'reserved_quantity' => 0]);
        $order4->lines()->create(['product_id' => $createdProducts[5]->id, 'quantity' => 20, 'reserved_quantity' => 0]); // متوفر 12 فقط
    }
}
