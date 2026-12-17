<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Santap - Healthy Meals Every Day')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    @auth

        <div class="admin-layout">

            <aside class="admin-sidebar">

                <div class="admin-brand">
                    <h2>santap<span>.</span></h2>
                    <p>Personal Meal Platform</p>
                </div>

                <div class="admin-profile">
                    <div class="admin-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>Customer</span>
                    </div>
                </div>

                <nav class="admin-nav">

                    <span class="admin-nav-label">MAIN MENU</span>

                    <a href="{{ route('dashboard') }}"
                       class="admin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span>▦</span>
                        Dashboard
                    </a>

                    <a href="{{ route('calendar.index') }}"
                       class="admin-nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <span>📅</span>
                        Calendar
                    </a>

                    <a href="{{ route('food-preferences.edit') }}"
                       class="admin-nav-link {{ request()->routeIs('food-preferences.*') ? 'active' : '' }}">
                        <span>♡</span>
                        Food Preferences
                    </a>

                    <a href="{{ route('chatbot') }}"
                       class="admin-nav-link {{ request()->routeIs('chatbot*') ? 'active' : '' }}">
                        <span>💬</span>
                        Santap Chat
                    </a>

                    <a href="{{ route('support.index') }}"
                       class="admin-nav-link {{ request()->routeIs('support.*') ? 'active' : '' }}">
                        <span>🎧</span>
                        Customer Support
                    </a>

                    <span class="admin-nav-label">ACCOUNT</span>

                    <a href="{{ route('settings.index') }}"
                       class="admin-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <span>⚙</span>
                        Settings
                    </a>

                    <span class="admin-nav-label">WEBSITE</span>

                    <a href="{{ route('home') }}"
                       class="admin-nav-link">
                        <span>⌂</span>
                        Home
                    </a>

                </nav>

                <div class="admin-sidebar-bottom">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="admin-logout">
                            <span>↪</span>
                            Log Out
                        </button>
                    </form>
                </div>

            </aside>

            <main class="admin-main">

                <header class="admin-topbar">
                    <div>
                        <span>SANTAP CUSTOMER AREA</span>
                        <h3>@yield('page-heading', 'Santap')</h3>
                    </div>

                    <span class="admin-online">
                        <span></span> Online
                    </span>
                </header>

                <div class="admin-content">
                    @yield('content')
                </div>

                <footer class="footer">
                    <p>© {{ date('Y') }} Santap. Eat well, live healthier.</p>
                </footer>

            </main>

        </div>

    @else

        <header class="navbar">
            <a href="{{ route('home') }}" class="brand">
                santap<span>.</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}#beranda">Home</a>
                <a href="{{ route('home') }}#menu">Our Menu</a>
                <a href="{{ route('home') }}#tentang">About Us</a>
                <a href="{{ route('home') }}#langganan">Subscriptions</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="login-link">Sign In</a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Get Started
                </a>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="footer">
            <p>© {{ date('Y') }} Santap. Eat well, live healthier.</p>
        </footer>

    @endauth

</body>
</html>