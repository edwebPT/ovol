

@extends('layouts.app')

@section('title', 'Shop')
@section('page-title', 'Shop')

@section('content')
    @php
        //$_SESSION['role'] = json_decode($_COOKIE['user'])->role;
        //print($_SESSION['role']);
    @endphp
    <div id="shop" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">

        <template id="product-card-template">
            <!-- Card -->
            <div class="group flex flex-col">
                <div class="relative">
                    <div class="aspect-4/4 overflow-hidden rounded-2xl">
                        <img class="size-full object-cover rounded-2xl" src="https://preline.co/assets/img/pro/coffee-shop/img2.png" alt="Product Image">
                    </div>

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

                <div class="mt-auto">
                    <a class="js-link py-2 px-3 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden focus:bg-primary-focus transition disabled:opacity-50 disabled:pointer-events-none" href="#">
                        Ver produto
                    </a>
                </div>
            </div>
            <!-- End Card -->
        </template>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function(event){


            function renderProducts(products) {
                const render = document.getElementById('shop');
                const template = document.getElementById('product-card-template');

                products.forEach(product => {
                    const clone = template.content.cloneNode(true);

                    // Basic fields
                    clone.querySelector('.js-name').textContent = product.name;
                    clone.querySelector('.js-price').textContent = `${product.price} €`;

                    // Link
                    clone.querySelector('.js-link').href = `/product/${product.id}`;


                    render.appendChild(clone);

                });
            }

            const data = requestAPI('products', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('shop').innerHTML = '<p>No products found</p>';
                    return;
                }
                renderProducts(result.data);
            }).catch(err => {
                document.getElementById('error').innerText = err.message;
                console.error(err);
            });
        });
    </script>
@endsection
