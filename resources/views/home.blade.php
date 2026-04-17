@extends('layouts.app')

@section('title', 'Welcome - ' . config('app.name'))

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="jumbotron pt-5 pb-5 text-center">
            <h1 class="display-4">Welcome to {{ config('app.name') }}</h1>
            <p class="lead">A production-ready Laravel boilerplate with security, authentication, and MySQL pre-configured.</p>

            @if(auth()->check())
                <div class="mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                </div>
            @else
                <div class="mt-4">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-success btn-lg">Register</a>
                </div>
            @endif
        </div>

        <div class="row mt-5">
            <div class="col-md-4 text-center">
                <h3>🔒 Secure</h3>
                <p>CSRF protection, XSS prevention, SQL injection protection, and more built-in.</p>
            </div>
            <div class="col-md-4 text-center">
                <h3>⚡ Fast</h3>
                <p>Optimized for performance with caching, rate limiting, and best practices.</p>
            </div>
            <div class="col-md-4 text-center">
                <h3>📱 Responsive</h3>
                <p>Bootstrap 5 responsive design that works on all devices.</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4 text-center">
                <h3>🔐 Authentication</h3>
                <p>User registration, login, and session management pre-configured.</p>
            </div>
            <div class="col-md-4 text-center">
                <h3>📊 Database</h3>
                <p>MySQL integration with Eloquent ORM and migrations system.</p>
            </div>
            <div class="col-md-4 text-center">
                <h3>📝 Logging</h3>
                <p>Activity logging, error logging, and monitoring built-in.</p>
            </div>
        </div>

        <div class="card shadow-sm mt-5">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Getting Started</h4>
            </div>
            <div class="card-body">
                <ol>
                    <li><strong>Read the Documentation:</strong> Check README.md for installation instructions</li>
                    <li><strong>Install Dependencies:</strong> Run <code>composer install</code> and <code>npm install</code></li>
                    <li><strong>Configure Database:</strong> Set up MySQL and update .env with credentials</li>
                    <li><strong>Run Migrations:</strong> Execute <code>php artisan migrate</code></li>
                    <li><strong>Start Development:</strong> Run <code>php artisan serve</code></li>
                    <li><strong>Build Features:</strong> Follow ADDING_BUSINESS_LOGIC.md to create your application</li>
                </ol>
            </div>
        </div>

        <div class="card shadow-sm mt-3">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Documentation Files</h4>
            </div>
            <div class="card-body">
                <ul>
                    <li><strong>README.md</strong> - Overview and installation guide</li>
                    <li><strong>BOILERPLATE_COMPONENTS.md</strong> - Detailed explanation of 15 core components</li>
                    <li><strong>ADDING_BUSINESS_LOGIC.md</strong> - Step-by-step guide with complete Blog example</li>
                    <li><strong>RATE_LIMITING.md</strong> - IP-based rate limiting documentation</li>
                    <li><strong>BOILERPLATE_SUMMARY.txt</strong> - Quick reference guide</li>
                </ul>
            </div>
        </div>

        <div class="text-center mt-5 pb-5">
            <p class="text-muted">This is a production-ready boilerplate. Build your business logic on top of this secure foundation!</p>
        </div>
    </div>
</div>
@endsection
