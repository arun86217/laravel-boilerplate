<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#212529">
    <link rel="manifest" href="/manifest.json">
    <title>@yield('title', 'Laravel Boilerplate')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
            /* notch / home-bar safe areas */
            padding-left: env(safe-area-inset-left, 0px);
            padding-right: env(safe-area-inset-right, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        nav {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            /* push content below status bar on notched devices */
            padding-top: max(0.5rem, env(safe-area-inset-top, 0px));
        }
        .container {
            margin-top: 2rem;
        }
        /* Fluid typography via clamp() */
        h1          { font-size: clamp(1.5rem,  5vw, 2.5rem);  }
        h2          { font-size: clamp(1.25rem, 4vw, 2rem);    }
        h3          { font-size: clamp(1.1rem,  3vw, 1.75rem); }
        h4          { font-size: clamp(1rem,    2.5vw, 1.5rem);}
        .display-4  { font-size: clamp(1.8rem,  7vw, 3.5rem);  }
        .navbar-brand { font-size: clamp(1rem, 3vw, 1.25rem);  }
        .nav-link   { font-size: clamp(0.72rem, 2.2vw, 0.95rem); white-space: nowrap; }
        footer p,
        footer a    { font-size: clamp(0.75rem, 2vw, 0.875rem); }
        /* Prevent nav links from wrapping onto a second row */
        .navbar-nav { flex-wrap: nowrap; }
        /* iOS input zoom prevention — font-size must be >= 16px */
        input, select, textarea { font-size: max(16px, 1rem) !important; }
        /* Long URL wrapping */
        .resource-url-link { word-break: break-all; }
        /* Column hiding on small screens */
        @media (max-width: 767px) {
            .hide-mobile { display: none !important; }
        }
        /* Small-screen layout adjustments */
        @media (max-width: 576px) {
            .card-body  { padding: 0.75rem !important; }
            .btn-lg     { font-size: 1rem !important; padding: 0.5rem 1rem !important; }
            main.container { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            .container  { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
        }
    </style>
    @yield('css')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(auth()->check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-semibold" href="{{ route('admin.dashboard') }}">
                                    &#9733; Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                {{ auth()->user()->name }}
                                @if(auth()->user()->isAdmin())
                                    <span class="badge bg-danger ms-1" style="font-size:.65rem;">Admin</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row gy-2 align-items-center">
                <div class="col-12 col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                </div>
                <div class="col-12 col-md-6 text-center text-md-end">
                    <p class="small mb-0">
                        <a href="{{ route('privacy') }}" class="text-white-50">Privacy Policy</a> |
                        <a href="{{ route('cookies') }}" class="text-white-50">Cookie Policy</a> |
                        <a href="{{ route('terms') }}" class="text-white-50">Terms of Service</a> |
                        <a href="{{ route('legal') }}" class="text-white-50">Legal Disclaimer</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // PWA service worker registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }

        // Swipe-right = go back (mirrors Android back-button behaviour in standalone PWA)
        (function () {
            var startX = 0, startY = 0;
            document.addEventListener('touchstart', function (e) {
                startX = e.changedTouches[0].screenX;
                startY = e.changedTouches[0].screenY;
            }, { passive: true });
            document.addEventListener('touchend', function (e) {
                var dx = e.changedTouches[0].screenX - startX;
                var dy = e.changedTouches[0].screenY - startY;
                if (Math.abs(dx) > 80 && Math.abs(dy) < 40) {
                    if (dx > 0) history.back();
                }
            }, { passive: true });
        })();
    </script>
    @yield('js')
</body>
</html>
