<?php

namespace App\Http\Controllers;

use App\Models\SaleOrder;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SaleOrderController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    public function index()
    {
        return Inertia::render('Orders/Index', [
            'orders' => SaleOrder::with('lines.product')->get(),
            'products' => \App\Models\Product::all()
        ]);
    }
       public function store(Request $request)
{
    $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    $order = SaleOrder::create([
        'order_number' => 'SO-' . strtoupper(uniqid()),
        'status' => 'draft'
    ]);

    foreach ($validated['items'] as $item) {
        $order->lines()->create([
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'reserved_quantity' => 0
        ]);
    }

    return back();
}

    public function reserve(SaleOrder $order)
    {
        try {
            $this->reservationService->reserveOrder($order);

            return back()->with('message', 'تمت عملية الحجز بنجاح!');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحجز: ' . $e->getMessage());
        }
    }
    public function inventory()
{
    $stock = \App\Models\StockQuant::with('product')->get();

    return Inertia::render('Inventory/Index', [
        'inventory' => $stock
    ]);
}
}
