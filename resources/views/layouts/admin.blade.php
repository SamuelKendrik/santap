<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Santap Admin')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">

    <div class="admin-layout">

        <aside class="admin-sidebar">

            <div class="admin-brand">
                <h2>santap<span>.</span></h2>
                <p>Customer Service Panel</p>
            </div>

            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <nav class="admin-nav">
                <span class="admin-nav-label">MAIN MENU</span>

                <a href="{{ route('admin.support.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.support.index') ? 'active' : '' }}">
                    <span>💬</span>
                    Customer Support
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
                    <span>ADMIN PANEL</span>
                    <h3>Customer Service</h3>
                </div>

                <span class="admin-online">
                    <span></span> Online
                </span>
            </header>

            <div class="admin-content">
                @yield('content')
            </div>
        </main>

    </div>

</body>
</html>