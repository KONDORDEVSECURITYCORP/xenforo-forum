@extends('layouts.app')

@section('title', 'Log In')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card-forum">
            <div class="card-header-forum text-center">
                <i class="fas fa-sign-in-alt me-2"></i>Log In
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="login" class="form-label">Username or Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="login" id="login" 
                                   class="form-control @error('login') is-invalid @enderror" 
                                   value="{{ old('login') }}" required autofocus>
                        </div>
                        @error('login')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" id="password" 
                                   class="form-control @error('password') is-invalid @enderror" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-forum w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-1"></i>Log In
                    </button>
                    
                    <div class="text-center">
                        <p class="mb-0 text-muted">
                            Don't have an account? <a href="{{ route('register') }}">Register</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
