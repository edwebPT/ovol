@extends('layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div id="orders" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
        <template id="product-card-template">
            <!-- Card -->
            <div class="group flex flex-col">
                <div class="relative">

                    <div class="pt-4">
                        <h3 class="font-medium md:text-lg text-foreground js-name">
                            El Mirador
                        </h3>

                        <p class="mt-2 font-semibold text-foreground js-price">
                            $7.50
                        </p>
                    </div>

                    <a class="after:absolute after:inset-0 after:z-1" href="#"></a>
                </div>
                <div class="mb-2 mt-4 text-sm">
                    <!-- List -->
                    <div class="flex flex-col">
                        <!-- Item -->
                        <div class="py-3 border-t border-line-2">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="font-medium text-foreground">Status:</span>
                                </div>

                                <div class="text-end">
                                    <span class="text-foreground js-status">Red Apple, Caramel, Aimond</span>
                                </div>
                            </div>
                        </div>
                        <!-- End Item -->

                    </div>
                    <!-- End List -->
                </div>
                <div class="mt-auto">
                    <a class="js-link py-2 px-3 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden focus:bg-primary-focus transition disabled:opacity-50 disabled:pointer-events-none" href="#">
                        Ver Order
                    </a>
                </div>
            </div>
            <!-- End Card -->
        </template>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function(event){

            function renderOrders(data) {
                const render = document.getElementById('orders');
                const template = document.getElementById('product-card-template');
console.log(data);
                data.forEach( order => {
                    const clone = template.content.cloneNode(true);

                    // Basic fields
                    clone.querySelector('.js-name').textContent = "Order #"+order.id;
                    clone.querySelector('.js-price').textContent = `${order.total} €`;
                    clone.querySelector('.js-status').textContent = order.status;

                    // Link
                    clone.querySelector('.js-link').href = `/order/${order.id}`;


                    render.appendChild(clone);

                });
            }

            const data = requestAPI('orders', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('product').innerHTML = '<p>No orders found</p>';
                    return;
                };
                renderOrders(result.data);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load product';
                console.error(err);
            });
        });
    </script>
@endsection
