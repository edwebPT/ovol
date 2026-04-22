<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'My App')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

{{-- NAVBAR --}}
<div style="background:#eee; padding:10px;">
    <a href="/orders">Orders</a>

    @if(auth()->check())
        <span style="margin-left:10px;">
            | Logged in as {{ auth()->user()->name }}
        </span>

        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @else
        <a href="/">Login</a>
    @endif
</div>

<hr>

{{-- PAGE CONTENT --}}
<div>
    @yield('content')
</div>

</body>
<script>
    async function requestAPI(url, method = "GET", data = null, token = null) {
        const headers = {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        };

        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        const options = {
            method,
            headers,
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(`/api/v1/${url}`, options);

        const result = await response.json();

        if (!response.ok) {
            throw result;
        }

        return result;
    }
</script>

</html>
