<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * List orders milik user login.
     */
    public function index(Request $request)
    {
        $orders = Order::with('items.product')

            ->latest()
            ->get();

        return response()->json([
            'data' => $orders,
        ], 200);
    }

    /**
     * Detail order.
     */
    public function show(Request $request, $id)
    {
        $order = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
                'errors' => [],
            ], 404);
        }

        return response()->json([
            'data' => $order,
        ], 200);
    }

    /**
     * Create order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('status', 'active')
                    ->first();

                if (!$product) {
                    throw new \Exception('Product not available or inactive');
                }

                $price = $product->price;
                $qty = $item['qty'];
                $subtotal = $price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update([
                'total_price' => $total,
            ]);

            DB::commit();

            $order->load('items.product');

            return response()->json([
                'data' => $order,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage(),
                'errors' => [],
            ], 400);
        }
    }
}
