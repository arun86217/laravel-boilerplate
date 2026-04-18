@extends('layouts.app')

@section('title', 'Admin Panel - ' . config('app.name'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0">Admin Panel</h1>
        <p class="text-muted mb-0">Logged in as {{ auth()->user()->name }}</p>
    </div>
    <span class="badge bg-danger fs-6">Administrator</span>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-4">
                <h2 class="fw-bold text-primary mb-1">{{ $totalUsers }}</h2>
                <p class="text-muted mb-0">Total Users</p>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-4">
                <h2 class="fw-bold text-danger mb-1">{{ $adminCount }}</h2>
                <p class="text-muted mb-0">Administrators</p>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-4">
                <h2 class="fw-bold text-success mb-1">{{ $totalUsers - $adminCount }}</h2>
                <p class="text-muted mb-0">Regular Users</p>
            </div>
        </div>
    </div>
</div>

{{-- Latest Users --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Latest Users</h5>
        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th class="hide-mobile">Email</th>
                    <th>Role</th>
                    <th class="hide-mobile">Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td class="hide-mobile">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>
                        <td class="text-muted small hide-mobile">{{ $user->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
