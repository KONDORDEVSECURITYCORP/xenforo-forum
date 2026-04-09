@extends('layouts.app')

@section('title', 'Conversations')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item active">Conversations</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Conversations</h4>
    <a href="{{ route('conversations.create') }}" class="btn btn-forum">
        <i class="fas fa-plus me-2"></i>Start Conversation
    </a>
</div>

<div class="card-forum">
    <div class="card-body p-0">
        @forelse($conversations as $conversation)
        <a href="{{ route('conversations.show', $conversation->conversation_id) }}" class="text-decoration-none">
            <div class="thread-item">
                <div class="d-flex">
                    <div class="me-3">
                        <img src="{{ $conversation->starter->avatar_url ?? '/images/default-avatar.svg' }}" alt="" class="avatar">
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="thread-title">{{ $conversation->title }}</span>
                                @if($conversation->reply_count > 0)
                                    <span class="badge bg-secondary ms-2">{{ $conversation->reply_count + 1 }} messages</span>
                                @endif
                            </div>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::createFromTimestamp($conversation->last_message_date)->diffForHumans() }}
                            </small>
                        </div>
                        <div class="text-muted small mt-1">
                            <span>Started by {{ $conversation->starter->username ?? 'Unknown' }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $conversation->recipient_count }} participants</span>
                        </div>
                        @if($conversation->last_message_username)
                        <div class="text-muted small mt-1">
                            <i class="fas fa-reply me-1"></i>
                            Last message by {{ $conversation->last_message_username }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div class="p-5 text-center text-muted">
            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
            <h5>No Conversations</h5>
            <p class="mb-3">You don't have any conversations yet.</p>
            <a href="{{ route('conversations.create') }}" class="btn btn-forum">
                <i class="fas fa-plus me-2"></i>Start a Conversation
            </a>
        </div>
        @endforelse
    </div>
</div>

@if($conversations->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $conversations->links() }}
</div>
@endif
@endsection
