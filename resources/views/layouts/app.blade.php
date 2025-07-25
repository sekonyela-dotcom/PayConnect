<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel App') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
    <a class="navbar-brand" href="#">Laravel Auth</a>

    <div class="ms-auto">
        @auth
            <span class="me-2">Welcome, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login.form') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
            <a href="{{ route('register.form') }}" class="btn btn-outline-success btn-sm">Register</a>
        @endguest
    </div>
</nav>
<div class="container">
    @yield('content')
</div>

</body>
</html>
