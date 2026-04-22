@extends('layouts.app')

@section('title', 'Cart')
@section('page-title', 'Cart')

@section('content')
    @if(session('cart'))
        <div id="cart" class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-8 lg:gap-1">
            @foreach($cart as $id => $item)
                <div class="group flex flex-col">

                    <div class="mb-2 mt-4 text-sm">
                        <!-- List -->
                        <div class="flex flex-col">
                            <!-- Item -->
                            <div class="py-3 border-t border-line-2">
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <div class="pt-4">
                                            <h3 class="font-medium md:text-lg text-foreground js-name">
                                                {{ $item['name'] }}
                                            </h3>

                                            <p class="mt-2 font-semibold text-foreground js-price">
                                                {{ $item['quantity'] }} x ${{ $item['price'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <form method="POST" action="/cart/remove/{{ $id }}">
                                            @csrf
                                            <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground ">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- End Item -->

                        </div>
                        <!-- End List -->
                    </div>
                </div>
            @endforeach
        </div>
        <div class="group flex flex-col">
            <div class="py-3 border-t border-line-2">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <span class="font-medium text-foreground"><b>Total:</b></span>
                    </div>
                    @php
                        $total = 0;
                        foreach($cart as $item) {
                            $total += $item['price'] * $item['quantity'];
                        }
                    @endphp
                    <div class="text-end">
                        <span class="text-foreground">{{$total}}</span>
                    </div>
                </div>
            </div>
        </div>
        <form id="create-order" method="POST" action="/orders">
            @csrf
            <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground ">
                Order Now
            </button>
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
                 const data = requestAPI("orders", "POST", {
                     //user_id : sessionStorage.getItem('token'),
                     items: cart
                }, sessionStorage.getItem('token'))

                data.then( result => {
                    if (!result || result.length === 0) {
                        document.getElementById('cart').innerHTML = '<p>No orders found</p>';
                        return;
                    }

                    console.log('RSULTS:', result);

                    renderOrder(result.data);
                }).catch(err => {
                    document.getElementById('error').innerText = err.message;
                    console.error(err);
                });
            });
        });

    </script>
@endsection
