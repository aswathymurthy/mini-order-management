<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Support\Facades\DB;


class OrderApiController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'items.product'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data'    => $orders
        ], 200);
    }

    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();
        try {
            $total = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for product: {$product->name}"
                    ], 422);
                }

                $lineTotal = $product->price * $item['quantity'];
                $total += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                ];

                // Deduct stock
                $product->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'customer_id'  => $request->customer_id,
                'total_amount' => $total,
                'status'       => 'pending',
            ]);

            $order->items()->createMany($orderItems);

            DB::commit();

            return response()->json([
                'success' => true,
                'data'    => $order->load('items.product', 'customer')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order)
    {
        return response()->json([
            'success' => true,
            'data'    => $order->load('items.product', 'customer')
        ], 200);
    }
}