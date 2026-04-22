<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder($user, array $items): Order
    {
        return DB::transaction(function () use ($user, $items) {

            $order = Order::create([
                'user_id' => $user->id,
                'order_status' => 'pending',
                'total' => 0,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                $lineTotal = $product->price * $item['quantity'];
                $total += $lineTotal;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            $order->update(['total' => $total]);

            return $order->load('items.product');
        });
    }

    public function updateStatus(Order $order, string $status): Order
    {
        $order->update([
            'order_status' => $status
        ]);

        event(new \App\Events\OrderStatusUpdated($order));

        return $order;
    }
}
