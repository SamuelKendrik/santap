@extends('layouts.app')

@section('title', 'Account Settings - Santap')
@section('page-heading', 'Account Settings')

@section('content')
<div class="settings-page">

    <div class="settings-heading">
        <div>
            <h1>Account Settings</h1>
            <p>Manage your personal information and delivery address.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="settings-alert success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Personal Information --}}
        <div class="settings-card">
            <div class="settings-section-heading">
                <div class="settings-icon">👤</div>
                <div>
                    <h3>Personal Information</h3>
                    <p>Your basic Santap account information.</p>
                </div>
            </div>

            @php
                $nameLocked = $user->name_changed_at &&
                    $user->name_changed_at->gt(now()->subDays(7));

                $phoneLocked = $user->phone_changed_at &&
                    $user->phone_changed_at->gt(now()->subDays(7));

                $addressLocked = $user->address_changed_at &&
                    $user->address_changed_at->gt(now()->subDays(7));
            @endphp

            <div class="settings-field">
                <label>Full Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    maxlength="255"
                    {{ $nameLocked ? 'readonly' : '' }}
                >

                @if($nameLocked)
                    <small class="cooldown-notice">
                        Your name can be changed again on
                        {{ $user->name_changed_at->copy()->addDays(7)->format('d M Y H:i') }}.
                    </small>
                @endif

                @error('name')
                    <small class="settings-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="settings-field">
                <label>Email Address</label>
                <input
                    type="email"
                    value="{{ $user->email }}"
                    readonly
                >
                <small class="cooldown-notice">
                    Your account email cannot be changed through these settings.
                </small>
            </div>

            <div class="settings-field">
                <label>Phone Number / WhatsApp</label>
                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone', $user->phone) }}"
                    maxlength="20"
                    {{ $phoneLocked ? 'readonly' : '' }}
                >

                @if($phoneLocked)
                    <small class="cooldown-notice">
                        Your phone number can be changed again on
                        {{ $user->phone_changed_at->copy()->addDays(7)->format('d M Y H:i') }}.
                    </small>
                @endif

                @error('phone')
                    <small class="settings-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Delivery Information --}}
        <div class="settings-card">
            <div class="settings-section-heading">
                <div class="settings-icon">📍</div>
                <div>
                    <h3>Delivery Information</h3>
                    <p>Your designated Santap meal delivery address.</p>
                </div>
            </div>

            <div class="settings-field">
                <label>Full Address</label>
                <textarea
                    name="address"
                    rows="3"
                    maxlength="1000"
                    {{ $addressLocked ? 'readonly' : '' }}
                >{{ old('address', $user->address) }}</textarea>

                @error('address')
                    <small class="settings-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="settings-grid">
                <div class="settings-field">
                    <label>City / Regency</label>
                    <input
                        type="text"
                        name="city"
                        value="{{ old('city', $user->city) }}"
                        maxlength="100"
                        {{ $addressLocked ? 'readonly' : '' }}
                    >

                    @error('city')
                        <small class="settings-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="settings-field">
                    <label>Postal Code</label>
                    <input
                        type="text"
                        name="postal_code"
                        value="{{ old('postal_code', $user->postal_code) }}"
                        maxlength="10"
                        {{ $addressLocked ? 'readonly' : '' }}
                    >

                    @error('postal_code')
                        <small class="settings-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            @if($addressLocked)
                <div class="cooldown-box">
                    <strong>🔒 Address Temporarily Locked</strong>
                    <p>
                        You can update your address again on
                        {{ $user->address_changed_at->copy()->addDays(7)->format('d M Y H:i') }}.
                    </p>
                </div>
            @else
                <div class="cooldown-box">
                    <strong>ℹ️ Address Change Policy</strong>
                    <p>
                        After updating your address, you must wait 7 days
                        before making another change.
                    </p>
                </div>
            @endif

            @error('address')
                <small class="settings-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="settings-actions">
            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>
        </div>

    </form>
</div>
@endsection