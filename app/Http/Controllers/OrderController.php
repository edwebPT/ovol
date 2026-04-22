<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Http\Resources\OrderResource;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;

class OrderController
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->items
        );

        return response()->json([
            'message' => 'Order created successfully',
            'data' => new OrderResource($order)
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $query = Order::with('items.product')->where('id', $id);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $order = $query->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'data' => new OrderResource($order)
        ], 200);
    }

    public function list(Request $request)
    {
        $query = Order::with('items.product');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'message' => 'Orders not found'
            ], 404);
        }

        return response()->json([
            'data' => OrderResource::collection($orders)
        ], 200);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $order = $this->orderService->updateStatus($order, $request->status);

        return response()->json([
            'message' => 'Order status updated',
            'data' => new OrderResource($order)
        ], 200);
    }
}
