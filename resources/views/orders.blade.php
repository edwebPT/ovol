@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div id="error" style="color:red;"></div>
    <div id="orders"></div>
    <script>
        document.addEventListener("DOMContentLoaded", function(event){

            function renderOrders(data) {
                const render = document.getElementById('orders');
                render.innerHTML = ''
                data.forEach(product => {
                    render.innerHTML += `
                        <h3>Order #${product.id}</h3>
                        <p>Status: ${product.order_status}</p>
                        <p>Total: ${product.total}</p>
                        <a href="/order/${product.id}">Ver Detalhes</a>
                        <hr/>
                    `;
                });
            }

            const data = requestAPI('orders', 'GET', null, sessionStorage.getItem('token'));
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('product').innerHTML = '<p>No orders found</p>';
                    return;
                }
                console.log(result);
                renderOrders(result.orders);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to load product';
                console.error(err);
            });
        });
    </script>
@endsection
