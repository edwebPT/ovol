<?php

namespace App\Http\Controllers;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $order = Order::create([
            'user_id' => $request->user()->id,
            'order_status' => 'pending',
            'total' => 0,
        ]);

        $total = 0;

        foreach ($request->items as $item) {

            $product = Product::findOrFail($item['product_id']);

            $lineTotal = $product->price * $item['quantity'];
            $total += $lineTotal;

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ]);
        }

        $order->update([
            'total' => $total
        ]);

        return response()->json($order->load('items.product'), 201);
    }

    public function show(Request $request, $id)
    {
        $response = null;
        if($request->user()->role === 'admin') {
            $response = Order::with('items.product')->
            where('id', '=', $id)->get();;
        }else{
            $response = Order::with('items.product')->
            where('user_id', '=', $request->user()->id)->
            where('id', '=', $id)->get();
        }
        if ($response->isEmpty()) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'order' => $response
        ], 201);
    }

    public function list(Request $request)
    {
        $response = null;
        if($request->user()->role === 'admin') {
            $response = Order::with('items.product')->get();
        }else{
            $response = Order::with('items.product')->
            where('user_id', '=', $request->user()->id
            )->get();
        }
        if ($response->isEmpty()) {
            return response()->json([
                'message' => 'Orders not found'
            ], 404);
        }
        return response()->json([
            'orders' => $response
        ], 201);
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,paid,shipped,delivered,cancelled',
        ]);

        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $order->update([
            'order_status' => $request->status
        ]);

        // 🔥 Dispatch event
        event(new OrderStatusUpdated($order));

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order
        ]);
    }
}
