@extends('layouts.app')

@section('title', 'Login - Santap')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1>Welcome Back!</h1>
            <p>Sign in to your Santap account and enjoy healthy meals every day.</p>
        </div>

        @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="example@email.com"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Sign In</button>
        </form>

        <p style="text-align: center; margin-top: 25px;">
            Don't have an account?
            <a href="{{ route('register') }}">Create an account</a>
        </p>
    </div>
</div>
@endsection