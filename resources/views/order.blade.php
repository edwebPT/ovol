@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div id="error" style="color:red;"></div>
    <div id="order"></div>

    <script>
        document.addEventListener("DOMContentLoaded", function(event){

            function renderOrder(data) {
                const render = document.getElementById('order');
                let html = '';
console.log('data', data[0])
                data = data[0];
                    html += `
                        <h1>Order #${data.id}</h1>
                        <a href="/orders">Go Back</a>
                        <p><b>User:</b> ${data.user_id}</p>
                        <p><b>Status:</b> ${data.order_status}</p>
                        <p><b>Order Created:</b> ${data.created_at}</p>
                        <p><b>Last Update:</b> ${data.updated_at}</p>
                        <p><b>Total:</b> ${data.total} €</p>
                        <h2>Products</h2>
                        <ul>`;
                    data.items.forEach( product => {
                        html += `
                        <li style="display: inline-flex;align-items: center;width: 100%;justify-content: space-between;">
                            <h3>${product.product.name}</h3>
                            <p><b>Price:</b> ${product.price} €</p>
                            <p><b>Quantity:</b> ${product.quantity}</p>
                            <a href="/product/${product.product.id}">Ver Produto</a>
                        </li>`;
                    })
                    html += `
                        </ul>
                        <hr/>
                    `;

                render.innerHTML = html;
            }

            const data = requestAPI('orders/{{ $id }}', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('order').innerHTML = '<p>No orders found</p>';
                    return;
                }
                renderOrder(result.order);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load product';
                console.error(err);
            });
        });
    </script>
@endsection
