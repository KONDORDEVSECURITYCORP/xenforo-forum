@extends('layouts.app')

@section('title', "What's New")

@section('content')
<div class="card-forum">
    <div class="card-header-forum">
        <i class="fas fa-bolt me-2"></i>What's New
    </div>
    
    @forelse($threads as $thread)
        <div class="thread-item d-flex align-items-center">
            <div class="me-3 position-relative">
                @if($thread->user)
                    <img src="{{ $thread->user->avatar_url }}" alt="{{ $thread->username }}" class="avatar">
                @endif
            </div>
            
            <div class="flex-grow-1">
                <div class="mb-1">
                    <a href="{{ route('thread.show', [$thread->thread_id, Str::slug($thread->title)]) }}" class="thread-title">
                        {{ $thread->title }}
                    </a>
                </div>
                <div class="text-muted small">
                    <a href="{{ route('member.show', [$thread->user_id, Str::slug($thread->username)]) }}" class="text-decoration-none">{{ $thread->username }}</a>
                    <span class="mx-1">·</span>
                    <a href="{{ route('forum.show', [$thread->node_id, Str::slug($thread->node->title ?? '')]) }}" class="text-decoration-none">{{ $thread->node->title ?? 'Unknown' }}</a>
                    <span class="mx-1">·</span>
                    <span>{{ $thread->relative_time }}</span>
                </div>
            </div>
            
            <div class="text-center px-3 d-none d-md-block" style="min-width: 80px;">
                <div class="fw-bold">{{ number_format($thread->reply_count) }}</div>
                <small class="text-muted">Replies</small>
            </div>
            
            <div class="d-none d-lg-block" style="min-width: 150px;">
                <div class="d-flex align-items-center">
                    @if($thread->lastPostUser)
                        <img src="{{ $thread->lastPostUser->avatar_url }}" alt="" class="avatar-sm me-2">
                    @endif
                    <div>
                        <div class="small">{{ $thread->relative_time }}</div>
                        <div class="text-muted small">by {{ $thread->last_post_username }}</div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="p-4 text-center text-muted">
            <i class="fas fa-inbox fa-2x mb-3"></i>
            <p class="mb-0">No new threads found.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $threads->links() }}
</div>
@endsection
