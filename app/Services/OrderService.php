<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

                // 🔒 Lock product row to prevent race conditions
                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'product_id' => 'Product not found.'
                    ]);
                }

                // ❌ STOCK CHECK (NEW)
                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for {$product->name}."
                    ]);
                }

                // 💰 calculate totals
                $lineTotal = $product->price * $item['quantity'];
                $total += $lineTotal;

                // 📦 create order item
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                // 📉 reduce stock (NEW)
                $product->decrement('stock', $item['quantity']);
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
