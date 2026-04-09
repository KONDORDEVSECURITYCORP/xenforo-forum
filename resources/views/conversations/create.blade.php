@extends('layouts.app')

@section('title', 'Start Conversation')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item"><a href="{{ route('conversations.index') }}">Conversations</a></li>
        <li class="breadcrumb-item active">Start Conversation</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-forum">
            <div class="card-header-forum">
                <i class="fas fa-envelope me-2"></i>Start a New Conversation
            </div>
            <div class="card-body p-4">
                <form action="{{ route('conversations.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label">Recipients</label>
                        <input type="text" name="recipients" class="form-control @error('recipients') is-invalid @enderror" 
                               value="{{ old('recipients', request('recipient')) }}" 
                               placeholder="Enter usernames separated by commas" required>
                        @error('recipients')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Separate multiple usernames with commas (e.g., User1, User2)</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title') }}" maxlength="150" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                  rows="8" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum 5 characters</small>
                    </div>
                    
                    <!-- BBCode Toolbar -->
                    <div class="mb-3 p-2 rounded" style="background-color: var(--xf-dark);">
                        <small class="text-muted">
                            <strong>BBCode:</strong>
                            [b]bold[/b] • [i]italic[/i] • [u]underline[/u] • [url=...]link[/url] • [quote]quote[/quote]
                        </small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('conversations.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-forum">
                            <i class="fas fa-paper-plane me-2"></i>Start Conversation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
