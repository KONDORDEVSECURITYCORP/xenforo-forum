@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item"><a href="{{ route('account') }}">Account</a></li>
        <li class="breadcrumb-item active">Password</li>
    </ol>
</nav>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card-forum">
            <div class="card-body p-0">
                <div class="p-4 text-center border-bottom" style="border-color: var(--xf-border) !important;">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="avatar-lg mb-3">
                    <h5 class="mb-1">{{ Auth::user()->username }}</h5>
                    <span class="text-muted">{{ Auth::user()->email }}</span>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('account') }}">
                        <i class="fas fa-user me-2"></i>Account Details
                    </a>
                    <a class="nav-link active" href="{{ route('account.password') }}">
                        <i class="fas fa-lock me-2"></i>Password
                    </a>
                    <a class="nav-link" href="{{ route('alerts') }}">
                        <i class="fas fa-bell me-2"></i>Alerts
                        @if(Auth::user()->alerts_unread > 0)
                            <span class="badge bg-danger ms-2">{{ Auth::user()->alerts_unread }}</span>
                        @endif
                    </a>
                    <a class="nav-link" href="{{ route('conversations.index') }}">
                        <i class="fas fa-envelope me-2"></i>Conversations
                    </a>
                    <a class="nav-link" href="{{ route('member.show', [Auth::id(), Str::slug(Auth::user()->username)]) }}">
                        <i class="fas fa-eye me-2"></i>View Profile
                    </a>
                </nav>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card-forum">
            <div class="card-header-forum">
                <i class="fas fa-lock me-2"></i>Change Password
            </div>
            <div class="card-body p-4">
                <form action="{{ route('account.password') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    
                    <div class="alert alert-info alert-forum">
                        <i class="fas fa-info-circle me-2"></i>
                        After changing your password, you may need to log in again on other devices.
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-forum">
                            <i class="fas fa-key me-2"></i>Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
