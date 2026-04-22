@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <h1>Login</h1>

    <div id="error" style="color:red;"></div>

    <form id="loginForm">
        @csrf

        <div>
            <input type="email" id="email" placeholder="Email" required>
        </div>

        <div>
            <input type="password" id="password" placeholder="Password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const errorBox = document.getElementById('error');
            errorBox.innerHTML = '';

            const formData = {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            }

            const data = requestAPI('auth/login', 'POST', formData);
            data.then( result => {
                if (!result || result.length === 0) {
                    document.getElementById('error').innerText = 'Failed to login';
                }


                sessionStorage.setItem("token", result.token);
                sessionStorage.setItem("user", result.user);

                setTimeout(() => {
                    window.location.href = "/shop";
                }, 50);
            }).catch(err => {
                document.getElementById('error').innerText = 'Failed to login';
                console.error(err);
            });
        });
    </script>
@endsection
