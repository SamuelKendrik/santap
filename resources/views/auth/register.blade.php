@extends('layouts.app')

@section('title', 'Create Account - Santap')

@section('content')
<div class="auth-container">
    <div class="auth-card register-card">
        <h1>Create Your Santap Account</h1>
        <p>Start your healthy eating journey with us.</p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <h3>Personal Information</h3>

            <label>Full Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
            >
            @error('name') <small>{{ $message }}</small> @enderror

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="example@email.com"
                required
            >
            @error('email') <small>{{ $message }}</small> @enderror

            <label>Phone Number / WhatsApp</label>
            <input
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx"
                maxlength="20"
                required
            >
            @error('phone') <small>{{ $message }}</small> @enderror

            <h3>Delivery Address</h3>

            <label>Full Address</label>
            <textarea
                name="address"
                rows="3"
                placeholder="Street name, house number, neighborhood, district, and other details"
                required
            >{{ old('address') }}</textarea>
            @error('address') <small>{{ $message }}</small> @enderror

            <label>City / Regency</label>
            <input
                type="text"
                name="city"
                value="{{ old('city') }}"
                placeholder="Example: South Tangerang"
                required
            >
            @error('city') <small>{{ $message }}</small> @enderror

            <label>Postal Code</label>
            <input
                type="text"
                name="postal_code"
                value="{{ old('postal_code') }}"
                placeholder="Example: 15310"
                maxlength="10"
                required
            >
            @error('postal_code') <small>{{ $message }}</small> @enderror

            <h3>Account Security</h3>

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="At least 8 characters"
                required
            >
            @error('password') <small>{{ $message }}</small> @enderror

            <label>Confirm Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Re-enter your password"
                required
            >

            <button type="submit">Create Account</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
    </div>
</div>
@endsection