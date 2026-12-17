@extends('layouts.app')

@section('title', 'Santap - Healthy Meals Every Day')

@section('content')

{{-- HERO / SLIDESHOW --}}
<section class="home-hero" id="beranda">
    <div class="hero-content">
        <span class="home-eyebrow">HEALTHY FOOD, HAPPIER LIFE</span>

        <h1>
            Eat Healthy,<br>
            <span>Live Better.</span>
        </h1>

        <p>
            Enjoy delicious and healthy meals every day.
            Santap helps manage your daily meal needs
            based on your preferences and lifestyle.
        </p>

        <div class="hero-buttons">
            @guest
                <a href="{{ route('register') }}" class="home-primary-btn">
                    Get Started →
                </a>
            @else
                <a href="{{ route('chatbot') }}" class="home-primary-btn">
                    Create a Meal Plan →
                </a>
            @endguest

            <a href="#tentang" class="home-secondary-btn">
                Discover Santap
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-slide active">
            <div class="hero-food-circle">🥗</div>
            <span>Fresh & Healthy</span>
        </div>

        <div class="hero-slide">
            <div class="hero-food-circle">🍱</div>
            <span>Delicious Everyday</span>
        </div>

        <div class="hero-slide">
            <div class="hero-food-circle">🥑</div>
            <span>Made For You</span>
        </div>

        <div class="hero-slide-dots">
            <button class="active" aria-label="Slide 1"></button>
            <button aria-label="Slide 2"></button>
            <button aria-label="Slide 3"></button>
        </div>
    </div>
</section>

{{-- ABOUT --}}
<section class="home-about" id="tentang">
    <div class="home-about-visual">
        <div class="about-decoration">🥬</div>
        <div class="about-main-icon">🍽️</div>
    </div>

    <div class="home-about-content">
        <span class="home-eyebrow">ABOUT SANTAP</span>

        <h2>Get to Know Santap</h2>

        <p>
            Santap is a healthy meal subscription platform
            that helps you enjoy delicious meals
            in a more convenient way.
        </p>

        <p>
            We provide personalized menu recommendations based on
            your food preferences, allergies, and dietary needs.
            With Santap, planning your daily meals
            becomes easier.
        </p>

        <a href="#cara-kerja" class="home-text-link">
            Learn How It Works →
        </a>
    </div>
</section>

{{-- WHY SANTAP --}}
<section class="home-benefits">
    <div class="home-section-heading">
        <span class="home-eyebrow">WHY CHOOSE SANTAP</span>
        <h2>Make Healthy Living Easier</h2>
        <p>Daily meal solutions designed around your needs.</p>
    </div>

    <div class="benefit-grid">
        <div class="benefit-card">
            <span>🥗</span>
            <h3>Personalized Menu</h3>
            <p>Food recommendations based on your preferences and needs.</p>
        </div>

        <div class="benefit-card">
            <span>📅</span>
            <h3>Meal Planning</h3>
            <p>Plan your breakfast, lunch, and dinner menus.</p>
        </div>

        <div class="benefit-card">
            <span>❤️</span>
            <h3>Food Preferences</h3>
            <p>Manage your favorite foods, disliked foods, and allergies.</p>
        </div>
    </div>
</section>

{{-- MENU --}}
<section class="home-menu" id="menu">
    <div class="home-section-heading">
        <span class="home-eyebrow">OUR MENU</span>
        <h2>Discover Your Favorite Meals</h2>
        <p>Explore the meals available at Santap.</p>
    </div>

    <div class="home-menu-grid">
        @forelse($menus as $menu)
            <div class="home-menu-card">
                <div class="home-menu-image">
                    @if($menu->image)
                        <img
                            src="{{ asset('storage/' . $menu->image) }}"
                            alt="{{ $menu->name }}"
                        >
                    @else
                        <span>🥗</span>
                    @endif
                </div>

                <div class="home-menu-info">
                    <span>{{ $menu->category }}</span>
                    <h3>{{ $menu->name }}</h3>
                    <p>{{ $menu->description }}</p>
                    <strong>
                        Rp {{ number_format((float) $menu->base_price, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        @empty
            <p>No menus are available at the moment.</p>
        @endforelse
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="home-how" id="cara-kerja">
    <div class="home-section-heading">
        <span class="home-eyebrow">HOW IT WORKS</span>
        <h2>Start Your Healthy Journey</h2>
        <p>Just a few steps to start enjoying Santap.</p>
    </div>

    <div class="how-grid">
        <div class="how-card">
            <span>01</span>
            <h3>Create an Account</h3>
            <p>Sign up and start using Santap's services.</p>
        </div>

        <div class="how-card">
            <span>02</span>
            <h3>Set Your Preferences</h3>
            <p>Choose your favorite foods, allergies, and dietary needs.</p>
        </div>

        <div class="how-card">
            <span>03</span>
            <h3>Choose a Plan</h3>
            <p>Select the Affordable, Regular, or Premium plan.</p>
        </div>

        <div class="how-card">
            <span>04</span>
            <h3>Enjoy Santap</h3>
            <p>Review your meal plan and enjoy your meal schedule.</p>
        </div>
    </div>
</section>

{{-- SUBSCRIPTION --}}
<section class="home-subscription" id="langganan">
    <div class="home-section-heading">
        <span class="home-eyebrow">OUR SUBSCRIPTION</span>
        <h2>Choose Your Subscription Plan</h2>
        <p>
            Every plan includes three meals per day
            for 30 days.
        </p>
    </div>

    <div class="subscription-package-grid">

        <div class="package-card">
            <span class="package-icon">🌱</span>
            <h3>Affordable</h3>
            <p>A practical option for your everyday meal needs.</p>
            <ul>
                <li>30-day subscription</li>
                <li>3 meals every day</li>
                <li>90 meals per plan</li>
            </ul>
            @guest
                <a href="{{ route('register') }}" class="package-button">
                    Get Started
                </a>
            @else
                <a href="{{ route('chatbot') }}" class="package-button">
                    Choose Plan
                </a>
            @endguest
        </div>

        <div class="package-card package-featured">
            <span class="package-popular">RECOMMENDED</span>
            <span class="package-icon">🥗</span>
            <h3>Regular</h3>
            <p>A balance of meal variety and everyday nutritional needs.</p>
            <ul>
                <li>30-day subscription</li>
                <li>3 meals every day</li>
                <li>90 meals per plan</li>
            </ul>
            @guest
                <a href="{{ route('register') }}" class="package-button">
                    Get Started
                </a>
            @else
                <a href="{{ route('chatbot') }}" class="package-button">
                    Choose Plan
                </a>
            @endguest
        </div>

        <div class="package-card">
            <span class="package-icon">⭐</span>
            <h3>Premium</h3>
            <p>A wider variety of meal options to enjoy.</p>
            <ul>
                <li>30-day subscription</li>
                <li>3 meals every day</li>
                <li>90 meals per plan</li>
            </ul>
            @guest
                <a href="{{ route('register') }}" class="package-button">
                    Get Started
                </a>
            @else
                <a href="{{ route('chatbot') }}" class="package-button">
                    Choose Plan
                </a>
            @endguest
        </div>

    </div>

    <p class="package-note">
        The final price is calculated based on the meals selected in your meal plan.
    </p>
</section>

{{-- FINAL CTA --}}
<section class="home-final-cta">
    <span>🥑</span>
    <h2>Start Living Healthier with Santap</h2>
    <p>Make meal planning easier and start your journey today.</p>

    @guest
        <a href="{{ route('register') }}" class="home-primary-btn">
            Join Santap →
        </a>
    @else
        <a href="{{ route('chatbot') }}" class="home-primary-btn">
            Start Meal Planning →
        </a>
    @endguest
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-slide-dots button');

    if (!slides.length || !dots.length) return;

    let currentSlide = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
            dots[i].classList.toggle('active', i === index);
        });

        currentSlide = index;
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index));
    });

    setInterval(() => {
        showSlide((currentSlide + 1) % slides.length);
    }, 4000);
});
</script>

@endsection