@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Login</h2>
    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Login</button>
        <a href="{{ route('register.form') }}" class="btn btn-link">Don't have an account?</a>
    </form><br>

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
     @endif
    <a href="{{ route('home') }}" class="btn btn-dark">Home</a>
</div>
@endsection
