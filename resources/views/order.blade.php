@extends('layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div id="order" class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-8 lg:gap-1">
        <template id="product-card-template">
            <!-- Card -->
            <div class="group flex flex-col">
                <div class="relative">
                    <div class="pt-4">
                        <h3 class="font-medium md:text-lg text-foreground js-name">
                            El Mirador
                        </h3>

                        <p class="mt-2 font-semibold text-foreground js-total-price">
                            $7.50
                        </p>
                    </div>

                    <a class="after:absolute after:inset-0 after:z-1" href="#"></a>
                </div>

            </div>
            <div class="mb-2 mt-4 text-sm">
                <!-- List -->
                <div class="flex flex-col">

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">User Nº:</span>
                            </div>

                            <div class="text-end">
                                <span class="text-foreground js-user">Red Apple, Caramel, Aimond</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">Status:</span>
                            </div>

                            <div class="flex justify-end">
                                <span class="text-foreground js-status">Colombia</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">Created at:</span>
                            </div>

                            <div class="flex justify-end">
                                <span class="text-foreground js-created">Colombia</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                </div>
                <!-- End List -->
            </div>
            <div class="mb-2 mt-4 text-sm">
                <!-- List -->
                <div class="flex flex-col js-items">

                </div>
            </div>
        </template>

        <template id="product-item-template">

            <div class="py-3 border-t border-line-2">
                <div class="grid grid-cols-4 gap-2" style="text-align: center;">
                    <div>
                        <b><span class="js-prod-name font-medium text-foreground">Created at:</span></b>
                    </div>
                    <div>
                        <span class="js-prod-price font-medium text-foreground">Created at:</span>
                    </div>
                    <div>
                        <span class="js-quantity font-medium text-foreground">Created at:</span>
                    </div>
                    <div >
                        <a class="js-goto py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground "></a>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function(event){
            function renderOrder(order) {
                const render = document.getElementById('order');

                const template = document.getElementById('product-card-template');
                const itemTemplate = document.getElementById('product-item-template');

                const clone = template.content.cloneNode(true);

                // Order data
                clone.querySelector('.js-name').textContent = "Order #" + order.id;
                clone.querySelector('.js-total-price').textContent = order.total + " €";
                clone.querySelector('.js-user').textContent = order.user;
                clone.querySelector('.js-status').textContent = order.status;
                clone.querySelector('.js-created').textContent = order.created_at;

                const itemsContainer = clone.querySelector('.js-items');

                order.items.forEach(product => {

                    const itemClone = itemTemplate.content.cloneNode(true);

                    itemClone.querySelector('.js-prod-name').textContent = product.name;
                    itemClone.querySelector('.js-prod-price').textContent = product.price + " €";
                    itemClone.querySelector('.js-quantity').textContent = "Qty: "+product.quantity;

                    const link = itemClone.querySelector('.js-goto');
                    link.textContent = "Ver Produto";
                    link.href = "/product/" + product.product_id;

                    itemsContainer.appendChild(itemClone);
                });

                render.appendChild(clone);
            }

            const data = requestAPI('orders/{{ $id }}', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('order').innerHTML = '<p>No orders found</p>';
                    return;
                }

                console.log('RSULTS:', result);

                renderOrder(result.data);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load product';
                console.error(err);
            });
        });
    </script>
@endsection
