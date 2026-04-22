@extends('layouts.app')

@section('title', 'Product')
@section('page-title', 'Product')

@section('content')

    <div id="product" class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-8 lg:gap-1">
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

            </div>
            <div class="mb-2 mt-4 text-sm">
                <!-- List -->
                <div class="flex flex-col">
                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">Desciption:</span>
                            </div>

                            <div class="text-end">
                                <span class="text-foreground js-description">Red Apple, Caramel, Aimond</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">Category:</span>
                            </div>

                            <div class="flex justify-end">
                                <span class="text-foreground js-category">Colombia</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">SKU:</span>
                            </div>

                            <div class="flex justify-end">
                                <span class="text-foreground js-sku">Colombia</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->

                    <!-- Item -->
                    <div class="py-3 border-t border-line-2">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <span class="font-medium text-foreground">In Stock:</span>
                            </div>

                            <div class="text-end">
                                <span class="text-foreground js-stock">Manizales</span>
                            </div>
                        </div>
                    </div>
                    <!-- End Item -->
                </div>
                <!-- End List -->
            </div>
            <div class="mt-auto">
                <form class="addtocart_form js-form" method="POST" action="/cart/add/${data.id}">
                    <input type="number" name="quantity" value="1" min="1" style="width: 100%; margin-bottom: 9px;">
                    <button type="submit" class="py-2 px-3 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden focus:bg-primary-focus transition disabled:opacity-50 disabled:pointer-events-none">ADD TO CART</button>
                </form>
            </div>
            <!-- End Card -->
        </template>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function(event){
            function renderProducts(data) {
                const render = document.getElementById('product');
                const template = document.getElementById('product-card-template');

                console.log(data);

                const clone = template.content.cloneNode(true);

                // Basic fields
                clone.querySelector('.js-name').textContent = data.name;
                clone.querySelector('.js-price').textContent = `${data.price} €`;
                clone.querySelector('.js-description').textContent = data.description;
                clone.querySelector('.js-category').textContent = data.category;
                clone.querySelector('.js-sku').textContent = data.sku;
                clone.querySelector('.js-stock').textContent = data.stock;
                clone.querySelector('.js-form').setAttribute("action", "/cart/add/"+data.id); ;

                // Link
                //clone.querySelector('.js-link').href = `/product/${product.id}`;


                render.appendChild(clone);


            }


            const data = requestAPI('products/{{ $id }}', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('product').innerHTML = '<p>No products found</p>';
                    return;
                }
                renderProducts(result.product);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load product';
                console.error(err);
            });
        });
    </script>
@endsection
