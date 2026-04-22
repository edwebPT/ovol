<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>

<h1>My Orders</h1>

@foreach($orders as $order)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <h3>Order #{{ $order->id }}</h3>
        <p>Status: {{ $order->order_status }}</p>
        <p>Total: {{ $order->total }}</p>

        <h4>Items:</h4>
        <ul>
            @foreach($order->items as $item)
                <li>
                    {{ $item->product->name }}
                    - Qty: {{ $item->quantity }}
                    - Price: {{ $item->price }}
                </li>
            @endforeach
        </ul>
    </div>
@endforeach

</body>
</html>
