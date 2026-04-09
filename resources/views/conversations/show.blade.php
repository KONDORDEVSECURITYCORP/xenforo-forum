@extends('layouts.app')

@section('title', $conversation->title)

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item"><a href="{{ route('conversations.index') }}">Conversations</a></li>
        <li class="breadcrumb-item active">{{ Str::limit($conversation->title, 30) }}</li>
    </ol>
</nav>

<!-- Conversation Header -->
<div class="card-forum mb-4">
    <div class="card-header-forum d-flex justify-content-between align-items-center">
        <span><i class="fas fa-envelope me-2"></i>{{ $conversation->title }}</span>
        <span class="badge bg-light text-dark">{{ $conversation->recipient_count }} participants</span>
    </div>
    <div class="card-body py-3">
        <div class="d-flex flex-wrap gap-2">
            <span class="text-muted me-2">Participants:</span>
            @foreach($conversation->recipients as $recipient)
                <a href="{{ route('member.show', [$recipient->user_id, Str::slug($recipient->username)]) }}" class="badge bg-secondary text-decoration-none">
                    {{ $recipient->username }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Messages -->
@foreach($messages as $message)
<div class="post-container">
    <div class="row g-0">
        <!-- User Info (Desktop) -->
        <div class="col-md-2 d-none d-md-block">
            <div class="post-user-info h-100">
                <a href="{{ route('member.show', [$message->user->user_id ?? 0, Str::slug($message->user->username ?? '')]) }}">
                    <img src="{{ $message->user->avatar_url ?? '/images/default-avatar.svg' }}" alt="" class="avatar-lg mb-2">
                </a>
                <div>
                    <a href="{{ route('member.show', [$message->user->user_id ?? 0, Str::slug($message->user->username ?? '')]) }}" class="fw-bold text-decoration-none">
                        {{ $message->username }}
                    </a>
                </div>
                @if($message->user && $message->user->custom_title)
                    <small class="text-muted">{{ $message->user->custom_title }}</small>
                @endif
            </div>
        </div>
        
        <!-- Message Content -->
        <div class="col-md-10">
            <div class="post-header">
                <!-- Mobile User Info -->
                <div class="d-md-none d-flex align-items-center">
                    <img src="{{ $message->user->avatar_url ?? '/images/default-avatar.svg' }}" alt="" class="avatar-sm me-2">
                    <a href="{{ route('member.show', [$message->user->user_id ?? 0, Str::slug($message->user->username ?? '')]) }}" class="fw-bold text-decoration-none">
                        {{ $message->username }}
                    </a>
                </div>
                <div class="d-none d-md-block"></div>
                <small class="text-muted">
                    {{ \Carbon\Carbon::createFromTimestamp($message->message_date)->format('M j, Y \a\t g:i A') }}
                </small>
            </div>
            <div class="post-body">
                <div class="post-content">
                    {!! nl2br(e($message->message)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Pagination -->
@if($messages->hasPages())
<div class="d-flex justify-content-center my-4">
    {{ $messages->links() }}
</div>
@endif

<!-- Reply Form -->
<div class="card-forum mt-4">
    <div class="card-header-forum">
        <i class="fas fa-reply me-2"></i>Reply to Conversation
    </div>
    <div class="card-body p-4">
        <form action="{{ route('conversations.reply', $conversation->conversation_id) }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                          rows="5" placeholder="Write your reply..." required>{{ old('message') }}</textarea>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- BBCode Toolbar -->
            <div class="mb-3 p-2 rounded" style="background-color: var(--xf-dark);">
                <small class="text-muted">
                    <strong>BBCode:</strong>
                    [b]bold[/b] • [i]italic[/i] • [u]underline[/u] • [url=...]link[/url] • [quote]quote[/quote]
                </small>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-forum">
                    <i class="fas fa-paper-plane me-2"></i>Send Reply
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
