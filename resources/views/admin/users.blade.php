@extends('layouts.app')

@section('title', 'Users - Admin Panel - ' . config('app.name'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All Users</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm">&larr; Back to Admin</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="hide-mobile">#</th>
                    <th>Name</th>
                    <th class="hide-mobile">Email</th>
                    <th>Role</th>
                    <th class="hide-mobile">Verified</th>
                    <th class="hide-mobile">Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-muted small hide-mobile">{{ $user->id }}</td>
                        <td>
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span class="badge bg-primary ms-1">You</span>
                            @endif
                        </td>
                        <td class="hide-mobile">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>
                        <td class="hide-mobile">
                            @if($user->email_verified_at)
                                <span class="text-success small">&#10003; Verified</span>
                            @else
                                <span class="text-warning small">Unverified</span>
                            @endif
                        </td>
                        <td class="text-muted small hide-mobile">{{ $user->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
