@extends('layouts.app')

@section('title', 'Shop')

@section('content')


    <div id="error" style="color:red;"></div>
    <div id="shop"></div>

    <script>
        document.addEventListener("DOMContentLoaded", function(event){
            function renderProducts(products) {
                const shop = document.getElementById('shop');
                shop.innerHTML = '';

                products.forEach(product => {
                    shop.innerHTML += `
                        <div class="product">
                            <h3>${product.name}</h3>
                            <p>${product.price} €</p>
                            <a href="/product/${product.id}">Ver Produto</a>
                            <form method="POST" action="/cart/add/${product.id}">
                                <input type="number" name="quantity" value="1" min="1">
                                <button type="submit">Add to Cart</button>
                            </form>
                        </div>
                        <hr/>`;
                });
            }

            const data = requestAPI('products', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('shop').innerHTML = '<p>No products found</p>';
                    return;
                }
                console.log(result);
                renderProducts(result.products);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load products';
                console.error(err);
            });
        });
    </script>
@endsection
