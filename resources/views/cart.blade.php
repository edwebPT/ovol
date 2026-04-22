@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    @if(session('cart'))
        <ul>
            @foreach($cart as $id => $item)
                <li>
                    {{ $item['name'] }} -
                    {{ $item['quantity'] }} x ${{ $item['price'] }}

                    <form method="POST" action="/cart/remove/{{ $id }}">
                        @csrf
                        <button type="submit">Remove</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <form id="create-order" method="POST" action="/orders">
            @csrf
            <button type="submit">Order Now</button>
        </form>
    @else
        <p>Cart is empty</p>
    @endif
    <script>
        document.addEventListener("DOMContentLoaded", function(event){
            const form = document.getElementById("create-order");

            form.addEventListener("submit", function(event) {
                event.preventDefault(); // prevents page reload
                const cart = @json(session('cart'));

                var user = sessionStorage.getItem('user')
                console.log("USER:", user.id);

                console.log( {
                    user_id : sessionStorage.getItem('user'),
                    items: cart
                });
                 const result = requestAPI("orders", "POST", {
                     //user_id : sessionStorage.getItem('token'),
                     items: cart
                }, sessionStorage.getItem('token'))
                console.log("Result:", result)
            });
        });

    </script>
@endsection
