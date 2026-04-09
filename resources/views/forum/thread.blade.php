@extends('layouts.app')

@section('title', $thread->title)

@section('content')
<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}"><i class="fas fa-home"></i> Forums</a></li>
        @foreach($breadcrumbs as $crumb)
            @if($crumb['url'])
                <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a></li>
            @else
                <li class="breadcrumb-item active">{{ Str::limit($crumb['title'], 50) }}</li>
            @endif
        @endforeach
    </ol>
</nav>

<!-- Thread Header -->
<div class="card-forum mb-4">
    <div class="card-header-forum">
        <div class="d-flex align-items-center flex-wrap gap-2">
            @if($thread->sticky)
                <span class="badge bg-warning text-dark"><i class="fas fa-thumbtack me-1"></i>Sticky</span>
            @endif
            @if(!$thread->discussion_open)
                <span class="badge bg-secondary"><i class="fas fa-lock me-1"></i>Locked</span>
            @endif
            <h1 class="h5 mb-0">{{ $thread->title }}</h1>
        </div>
    </div>
    <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background-color: var(--xf-dark);">
        <div class="text-muted small">
            <span>Started by <a href="{{ route('member.show', [$thread->user_id, Str::slug($thread->username)]) }}" class="text-decoration-none">{{ $thread->username }}</a></span>
            <span class="mx-2">·</span>
            <span>{{ $thread->post_date_formatted }}</span>
            <span class="mx-2">·</span>
            <span><i class="fas fa-eye me-1"></i>{{ number_format($thread->view_count) }} views</span>
            <span class="mx-2">·</span>
            <span><i class="fas fa-comments me-1"></i>{{ number_format($thread->reply_count) }} replies</span>
        </div>
        <div>
            {{ $posts->links() }}
        </div>
    </div>
</div>

<!-- Posts -->
@foreach($posts as $post)
    <div class="post-container" id="post-{{ $post->post_id }}">
        <div class="row g-0">
            <!-- User Info (Desktop) -->
            <div class="col-md-2 d-none d-md-block">
                <div class="post-user-info h-100">
                    <a href="{{ route('member.show', [$post->user_id, Str::slug($post->username)]) }}">
                        <img src="{{ $post->user->avatar_url ?? asset('images/default-avatar.svg') }}" alt="{{ $post->username }}" class="avatar-lg mb-2">
                    </a>
                    <div>
                        <a href="{{ route('member.show', [$post->user_id, Str::slug($post->username)]) }}" 
                           class="fw-bold text-decoration-none d-block"
                           style="{{ $post->user->userGroup->username_css ?? '' }}">
                            {{ $post->username }}
                        </a>
                        @if($post->user && $post->user->userGroup)
                            <span class="user-title" style="background-color: var(--xf-primary);">
                                {{ $post->user->userGroup->user_title ?: $post->user->userGroup->title }}
                            </span>
                        @endif
                    </div>
                    <div class="mt-3 small text-muted">
                        <div><i class="fas fa-comment me-1"></i>{{ number_format($post->user->message_count ?? 0) }} messages</div>
                        <div><i class="fas fa-heart me-1"></i>{{ number_format($post->user->reaction_score ?? 0) }} reactions</div>
                    </div>
                </div>
            </div>
            
            <!-- Post Content -->
            <div class="col-md-10">
                <div class="post-header">
                    <!-- Mobile User Info -->
                    <div class="d-flex align-items-center d-md-none">
                        <img src="{{ $post->user->avatar_url ?? asset('images/default-avatar.svg') }}" alt="" class="avatar-sm me-2">
                        <a href="{{ route('member.show', [$post->user_id, Str::slug($post->username)]) }}" class="text-decoration-none fw-bold">
                            {{ $post->username }}
                        </a>
                    </div>
                    <div class="d-none d-md-block">
                        <a href="#post-{{ $post->post_id }}" class="text-muted text-decoration-none small">
                            {{ $post->post_date_formatted }}
                        </a>
                    </div>
                    <div class="text-muted small">
                        <span class="d-md-none">{{ $post->relative_time }}</span>
                        <a href="#post-{{ $post->post_id }}" class="text-muted text-decoration-none ms-2">#{{ $post->position + 1 }}</a>
                    </div>
                </div>
                
                <div class="post-body">
                    <div class="post-content">
                        {!! $post->parsed_message !!}
                    </div>
                    
                    @if($post->isEdited())
                        <div class="text-muted small mt-3">
                            <i class="fas fa-edit me-1"></i>Last edited: {{ $post->last_edit_formatted }}
                        </div>
                    @endif
                    
                    @if($post->user && $post->user->profile && $post->user->profile->signature)
                        <hr style="border-color: var(--xf-border);">
                        <div class="text-muted small fst-italic">
                            {{ $post->user->profile->signature }}
                        </div>
                    @endif
                </div>
                
                <div class="post-footer d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        @if($post->reaction_score != 0)
                            <span class="reaction-btn">
                                <i class="fas fa-thumbs-up text-primary me-1"></i>{{ $post->reaction_score }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        @auth
                            <button class="btn btn-sm btn-outline-secondary" title="React">
                                <i class="fas fa-smile"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" title="Quote">
                                <i class="fas fa-quote-right"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" title="Reply">
                                <i class="fas fa-reply"></i>
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- Pagination -->
<div class="my-4">
    {{ $posts->links() }}
</div>

<!-- Reply Form -->
@auth
    @if($thread->isOpen())
        <div class="card-forum">
            <div class="card-header-forum">
                <i class="fas fa-reply me-2"></i>Post Reply
            </div>
            <div class="card-body p-4">
                <form action="{{ route('thread.reply', $thread->thread_id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                  rows="6" placeholder="Write your reply..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Basic BBCode is supported: [b], [i], [u], [url], [img], [quote], [code]
                        </small>
                        <button type="submit" class="btn btn-forum">
                            <i class="fas fa-paper-plane me-1"></i>Post Reply
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-secondary text-center">
            <i class="fas fa-lock me-2"></i>This thread is closed for new replies.
        </div>
    @endif
@else
    <div class="alert alert-info text-center">
        <i class="fas fa-sign-in-alt me-2"></i>
        <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a> to reply to this thread.
    </div>
@endauth
@endsection
