@extends('layouts.app')

@section('title', 'Product')

@section('content')

    <div id="error" style="color:red;"></div>
    <div id="product"></div>
    <script>
        document.addEventListener("DOMContentLoaded", function(event){
            function renderProducts(data) {
                const render = document.getElementById('product');
                render.innerHTML += `
                    <h1>${data.name}</h1>
                    <p>${data.description}</p>
                    <h4>${data.price} €</h4>
                    <h5>${data.stock} in stock</h5>
                    <a href="/shop">Go Back</a>
                    <form method="POST" action="/cart/add/${data.id}">
                        <input type="number" name="quantity" value="1" min="1">
                        <button type="submit">Add to Cart</button>
                    </form>
                `;
            }


            const data = requestAPI('products/{{ $id }}', 'GET', null, sessionStorage.getItem('token'));

            console.log("DATA", data);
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
