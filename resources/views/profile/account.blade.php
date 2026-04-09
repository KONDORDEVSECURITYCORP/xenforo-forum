@extends('layouts.app')

@section('title', 'Account Settings')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item active">Account Settings</li>
    </ol>
</nav>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card-forum">
            <div class="card-body p-0">
                <div class="p-4 text-center border-bottom" style="border-color: var(--xf-border) !important;">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="avatar-lg mb-3">
                    <h5 class="mb-1">{{ $user->username }}</h5>
                    <span class="text-muted">{{ $user->email }}</span>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('account') && !request()->routeIs('account.password') ? 'active' : '' }}" href="{{ route('account') }}">
                        <i class="fas fa-user me-2"></i>Account Details
                    </a>
                    <a class="nav-link {{ request()->routeIs('account.password') ? 'active' : '' }}" href="{{ route('account.password') }}">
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
                    <a class="nav-link" href="{{ route('member.show', [$user->user_id, Str::slug($user->username)]) }}">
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
                <i class="fas fa-user-cog me-2"></i>Account Settings
            </div>
            <div class="card-body p-4">
                <form action="{{ route('account') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Custom Title</label>
                            <input type="text" name="custom_title" class="form-control @error('custom_title') is-invalid @enderror" value="{{ old('custom_title', $user->custom_title) }}" maxlength="50">
                            @error('custom_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Displayed below your username</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <select name="timezone" class="form-select @error('timezone') is-invalid @enderror">
                                @foreach(timezone_identifiers_list() as $tz)
                                    <option value="{{ $tz }}" {{ old('timezone', $user->timezone) == $tz ? 'selected' : '' }}>{{ $tz }}</option>
                                @endforeach
                            </select>
                            @error('timezone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <hr class="my-4" style="border-color: var(--xf-border);">
                    <h5 class="mb-4"><i class="fas fa-id-card me-2"></i>Profile Information</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $user->profile->location ?? '') }}" maxlength="100">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $user->profile->website ?? '') }}" placeholder="https://">
                            @error('website')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">About You</label>
                        <textarea name="about" class="form-control @error('about') is-invalid @enderror" rows="4" maxlength="2000">{{ old('about', $user->profile->about ?? '') }}</textarea>
                        @error('about')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Tell others about yourself (max 2000 characters)</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Signature</label>
                        <textarea name="signature" class="form-control @error('signature') is-invalid @enderror" rows="3" maxlength="500">{{ old('signature', $user->profile->signature ?? '') }}</textarea>
                        @error('signature')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Displayed below your posts (max 500 characters)</small>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-forum">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
