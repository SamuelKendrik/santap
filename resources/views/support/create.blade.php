@extends('layouts.app')

@section('title', 'Create Support Ticket - Santap')

@section('content')
<div class="support-page">

    <a href="{{ route('support.index') }}" class="support-back-link">
        ← Back to Help Center
    </a>

    <div class="support-form-card">

        <div class="support-form-heading">
            <span class="support-eyebrow">SANTAP CUSTOMER CARE</span>
            <h1>Create a Support Ticket</h1>
            <p>
                Tell us about your issue or question.
                The Santap team will help you resolve it.
            </p>
        </div>

        <form action="{{ route('support.store') }}" method="POST" class="support-form">
            @csrf

            <div class="support-field">
                <label for="subject">Ticket Subject</label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject') }}"
                    placeholder="Example: Subscription payment issue"
                    required
                >

                @error('subject')
                    <span class="support-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="support-field">
                <label for="category">Support Category</label>

                <select id="category" name="category" required>
                    <option value="">Select a support category</option>
                    <option value="subscription" {{ old('category') == 'subscription' ? 'selected' : '' }}>
                        Subscription
                    </option>
                    <option value="payment" {{ old('category') == 'payment' ? 'selected' : '' }}>
                        Payment
                    </option>
                    <option value="menu" {{ old('category') == 'menu' ? 'selected' : '' }}>
                        Meal Menu
                    </option>
                    <option value="account" {{ old('category') == 'account' ? 'selected' : '' }}>
                        Account
                    </option>
                    <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>
                        Other
                    </option>
                </select>

                @error('category')
                    <span class="support-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="support-field">
                <label for="message">Issue Description</label>

                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    placeholder="Please describe your issue or question in detail..."
                    required
                >{{ old('message') }}</textarea>

                @error('message')
                    <span class="support-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="support-form-actions">
                <a href="{{ route('support.index') }}" class="support-secondary-btn">
                    Cancel
                </a>

                <button type="submit" class="support-primary-btn">
                    Submit Ticket →
                </button>
            </div>

        </form>

    </div>

</div>
@endsection