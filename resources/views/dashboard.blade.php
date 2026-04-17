@extends('layouts.app')

@section('title', 'Dashboard - ' . config('app.name'))

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-0">Dashboard</h1>
                <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}!</p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm">
                    &#9733; Admin Panel
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">User Profile</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p><strong>Member Since:</strong> {{ auth()->user()->created_at->format('F j, Y') }}</p>
                    <a href="#" class="btn btn-primary btn-sm">Edit Profile</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Getting Started</h5>
                </div>
                <div class="card-body">
                    <p>This is your dashboard. Here you can manage your account and view your resources.</p>
                    <p class="small text-muted">This template is ready for you to add your business logic and custom features.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Documentation</h5>
                </div>
                <div class="card-body">
                    <p>Check the README.md for installation instructions and ADDING_BUSINESS_LOGIC.md for how to add features.</p>
                    <a href="https://laravel.com/docs" class="btn btn-info btn-sm" target="_blank">Laravel Docs</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Next Steps</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Read the README.md to understand the boilerplate structure</li>
                        <li>Review BOILERPLATE_COMPONENTS.md to learn about pre-configured components</li>
                        <li>Follow ADDING_BUSINESS_LOGIC.md to create your first feature (see the Blog example)</li>
                        <li>Create your models, migrations, and controllers</li>
                        <li>Add your routes to routes/web.php</li>
                        <li>Build your views in resources/views/</li>
                        <li>Test everything thoroughly before deployment</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
