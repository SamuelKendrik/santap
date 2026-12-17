@extends('layouts.app')

@section('title', 'Dashboard - Santap')

@section('content')

@php
    $translatePlan = fn ($plan) => [
        'Murah' => 'Affordable',
        'Reguler' => 'Regular',
        'Premium' => 'Premium',
    ][$plan] ?? $plan;

    $translateCategory = fn ($category) => [
        'breakfast' => 'Breakfast',
        'lunch' => 'Lunch',
        'dinner' => 'Dinner',
    ][strtolower($category ?? '')] ?? ($category ?? 'Healthy Food');

    $translateStatus = fn ($status) => [
        'scheduled' => 'Scheduled',
        'pending' => 'Pending',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ][strtolower($status ?? '')] ?? ucfirst($status ?? 'Unknown');
@endphp

<div class="dashboard-page">

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="preference-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="preference-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- WELCOME SECTION --}}
    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">CUSTOMER DASHBOARD</span>
            <h1>Hello, {{ $user->name }}! 👋</h1>
            <p>Welcome back! Let's take care of your healthy eating needs today.</p>
        </div>

        <div class="welcome-decoration">
            <span>🥗</span>
        </div>
    </section>

    {{-- SUMMARY CARDS --}}
    <section class="dashboard-stats">

        <div class="dashboard-stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <p>Subscription Status</p>

                @if($subscription)
                    <h3>Active</h3>
                    <span>{{ $translatePlan($subscription->plan_name) }}</span>
                @else
                    <h3>Not Active</h3>
                    <span>Choose your plan to get started</span>
                @endif
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon">🍱</div>
            <div>
                <p>Active Orders</p>
                <h3>{{ $activeOrderCount }} Orders</h3>
                <span>
                    {{ $activeOrderCount > 0 ? 'Your orders are being processed' : 'No active orders yet' }}
                </span>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon">📅</div>
            <div>
                <p>Meal Schedule</p>
                <h3>{{ $upcomingMeals->count() }} Scheduled</h3>
                <span>
                    {{ $upcomingMeals->count() > 0 ? 'Upcoming meal schedules' : 'No upcoming meal schedules' }}
                </span>
            </div>
        </div>

    </section>

    {{-- SUBSCRIPTION SECTION --}}
    <section class="dashboard-section">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-eyebrow">YOUR SUBSCRIPTION</span>
                <h2>My Subscription</h2>
            </div>
        </div>

        @if($subscription)

            @php
                $today = \Carbon\Carbon::today();
                $startDate = $subscription->start_date
                    ? \Carbon\Carbon::parse($subscription->start_date)
                    : null;
                $endDate = $subscription->end_date
                    ? \Carbon\Carbon::parse($subscription->end_date)
                    : null;

                $totalDays = ($startDate && $endDate)
                    ? max(1, $startDate->diffInDays($endDate) + 1)
                    : 30;

                $elapsedDays = $startDate
                    ? max(0, min($totalDays, $startDate->diffInDays($today)))
                    : 0;

                $progress = min(100, ($elapsedDays / $totalDays) * 100);
                $remainingDays = $endDate && $today->lte($endDate)
                    ? $today->diffInDays($endDate) + 1
                    : 0;
            @endphp

            <div class="subscription-card">

                <div class="subscription-card-top">
                    <div class="subscription-plan-icon">🥗</div>

                    <div class="subscription-plan-info">
                        <span class="subscription-label">SUBSCRIPTION PLAN</span>
                        <h3>{{ $translatePlan($subscription->plan_name) }}</h3>
                        <p>Healthy meals selected to meet your daily needs.</p>
                    </div>

                    <div class="subscription-status">
                        <span class="subscription-status-dot"></span>
                        Active
                    </div>
                </div>

                <div class="subscription-price-area">
                    <span>Total Plan Price</span>
                    <h2>
                        Rp {{ number_format((float) $subscription->price, 0, ',', '.') }}
                    </h2>
                    <small>For a 30-day subscription period</small>
                </div>

                <div class="subscription-divider"></div>

                <div class="subscription-dates">
                    <div class="subscription-date-item">
                        <span class="subscription-date-icon">📅</span>
                        <div>
                            <small>START DATE</small>
                            <strong>{{ $subscription->start_date?->format('d M Y') ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="subscription-date-item">
                        <span class="subscription-date-icon">🏁</span>
                        <div>
                            <small>END DATE</small>
                            <strong>{{ $subscription->end_date?->format('d M Y') ?? '-' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="subscription-progress-area">
                    <div class="subscription-progress-heading">
                        <span>Subscription Period</span>
                        <strong>{{ $remainingDays }} days remaining</strong>
                    </div>

                    <div class="subscription-progress-track">
                        <div
                            class="subscription-progress-fill"
                            style="width: {{ $progress }}%;"
                        ></div>
                    </div>

                    <div class="subscription-progress-footer">
                        <span>{{ $elapsedDays }} days elapsed</span>
                        <span>{{ $totalDays }} days total</span>
                    </div>
                </div>

                <div class="subscription-card-footer">
                    <p>
                        <span>🥬</span>
                        Enjoy healthy meals with Santap!
                    </p>

                    <form
                        action="{{ route('subscription.cancel') }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to cancel your subscription? After cancellation, you can update your preferences and choose a new plan.')"
                    >
                        @csrf

                        <button type="submit" class="cancel-subscription-button">
                            Cancel Subscription
                        </button>
                    </form>
                </div>

            </div>

        @else

            <div class="subscription-empty">
                <div class="empty-icon">🥗</div>
                <h3>No Subscription Plan Yet</h3>
                <p>
                    You don't have an active subscription.
                    Choose a healthy meal plan that suits your needs.
                </p>
                <a href="{{ route('home') }}#langganan" class="dashboard-btn">
                    View Subscription Plans
                    <span>→</span>
                </a>
            </div>

        @endif
    </section>

    {{-- MEAL SCHEDULE --}}
    <section class="dashboard-section">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-eyebrow">YOUR MEALS</span>
                <h2>Meal Schedule</h2>
            </div>

            <a href="{{ route('home') }}#menu" class="dashboard-text-link">
                View Menu →
            </a>
        </div>

        @forelse($upcomingMeals as $meal)

            <div class="meal-empty">
                <div class="meal-empty-icon">🍽️</div>

                <div>
                    <h3>{{ $meal->meal_name }}</h3>

                    <p>
                        {{ $meal->scheduled_date->format('d M Y') }}
                    </p>

                    @if($meal->description)
                        <p>{{ $meal->description }}</p>
                    @endif

                    <p>
                        Status:
                        <strong>{{ $translateStatus($meal->status) }}</strong>
                    </p>
                </div>
            </div>

        @empty

            <div class="meal-empty">
                <div class="meal-empty-icon">🍽️</div>
                <div>
                    <h3>No Meal Schedule Yet</h3>
                    <p>
                        Your meal schedule will appear here once you have
                        an active subscription.
                    </p>
                </div>
            </div>

        @endforelse
    </section>

    {{-- RECOMMENDED MENUS --}}
    <section class="dashboard-section">

        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-eyebrow">MADE FOR YOU</span>
                <h2>Recommended for You</h2>
                <p>Handpicked meals based on your food preferences.</p>
            </div>

            <a href="{{ route('home') }}#menu" class="dashboard-text-link">
                All Menus →
            </a>
        </div>

        @if($recommendedMenus->isNotEmpty())

            <div class="recommended-menu-grid">

                @foreach($recommendedMenus as $menu)

                    <div class="recommended-menu-card">

                        <div class="recommended-menu-image">

                            @if($menu->image)
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                >
                            @else
                                <span>🥗</span>
                            @endif

                        </div>

                        <div class="recommended-menu-content">

                            <span class="recommended-menu-category">
                                {{ $translateCategory($menu->category) }}
                            </span>

                            <h3>{{ $menu->name }}</h3>

                            <p>
                                {{ $menu->description ?? 'A healthy meal selected by Santap.' }}
                            </p>

                            <div class="recommended-menu-ingredients">
                                <span>Ingredients:</span>

                                {{ $menu->ingredients->pluck('name')->implode(', ') }}
                            </div>

                            <div class="recommended-menu-footer">

                                <strong>
                                    Rp {{ number_format((float) $menu->base_price, 0, ',', '.') }}
                                </strong>

                                <span class="recommendation-badge">
                                    ✓ Recommended
                                </span>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="meal-empty">
                <div class="meal-empty-icon">🥗</div>

                <div>
                    <h3>No Menu Recommendations Yet</h3>

                    <p>
                        There are currently no menus matching your preferences
                        and allergy restrictions. Try updating your food preferences
                        or check the available menu list.
                    </p>
                </div>
            </div>

        @endif

    </section>

    {{-- QUICK ACTIONS --}}
    <section class="dashboard-section">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-eyebrow">QUICK ACCESS</span>
                <h2>What Would You Like to Do?</h2>
            </div>
        </div>

        <div class="dashboard-actions">

            <a href="{{ route('home') }}#langganan" class="dashboard-action-card">
                <span>📦</span>
                <div>
                    <h3>Choose a Subscription</h3>
                    <p>Find the right plan for your needs.</p>
                </div>
                <span class="action-arrow">→</span>
            </a>

            <a href="{{ route('food-preferences.edit') }}" class="dashboard-action-card">
                <span>🥗</span>
                <div>
                    <h3>Manage Preferences</h3>
                    <p>Manage your favorite foods and allergies.</p>
                </div>
                <span class="action-arrow">→</span>
            </a>

            <a href="{{ route('support.index') }}" class="dashboard-action-card">
                <span>💬</span>
                <div>
                    <h3>Contact Us</h3>
                    <p>Need help? Chat with the Santap support team.</p>
                </div>
                <span class="action-arrow">→</span>
            </a>

        </div>
    </section>

</div>

@endsection