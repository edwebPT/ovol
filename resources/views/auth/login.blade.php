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

            const data = requestAPI('api/v1/auth/login', 'POST', formData);

            console.log(data)
            sessionStorage.setItem("token", data.token);
            sessionStorage.setItem("user", data.user);

            if (!response.ok) {
                errorBox.innerHTML = data.message || 'Login failed';
                return;
            }

            // success → redirect
            window.location.href = '/shop';
        });
    </script>
@endsection
