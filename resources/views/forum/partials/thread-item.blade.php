<div class="thread-item d-flex align-items-center">
    <div class="me-3 position-relative">
        @if($thread->user)
            <img src="{{ $thread->user->avatar_url }}" alt="{{ $thread->username }}" class="avatar">
            @if($thread->user->isOnline())
                <span class="online-indicator"></span>
            @endif
        @else
            <div class="avatar bg-secondary d-flex align-items-center justify-content-center">
                <i class="fas fa-user"></i>
            </div>
        @endif
    </div>
    
    <div class="flex-grow-1">
        <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
            @if($isSticky ?? false)
                <span class="thread-prefix thread-sticky"><i class="fas fa-thumbtack"></i></span>
            @endif
            @if($thread->prefix)
                <span class="thread-prefix" style="background-color: var(--xf-primary);">{{ $thread->prefix->title ?? '' }}</span>
            @endif
            @if(!$thread->discussion_open)
                <span class="thread-prefix bg-secondary"><i class="fas fa-lock"></i></span>
            @endif
            <a href="{{ route('thread.show', [$thread->thread_id, Str::slug($thread->title)]) }}" class="thread-title">
                {{ $thread->title }}
            </a>
        </div>
        <div class="text-muted small">
            <a href="{{ route('member.show', [$thread->user_id, Str::slug($thread->username)]) }}" class="text-decoration-none">{{ $thread->username }}</a>
            <span class="mx-1">·</span>
            <span>{{ $thread->post_date_formatted }}</span>
        </div>
    </div>
    
    <div class="text-center px-3 d-none d-md-block" style="min-width: 80px;">
        <div class="fw-bold">{{ number_format($thread->reply_count) }}</div>
        <small class="text-muted">Replies</small>
    </div>
    
    <div class="text-center px-3 d-none d-md-block" style="min-width: 80px;">
        <div class="fw-bold">{{ number_format($thread->view_count) }}</div>
        <small class="text-muted">Views</small>
    </div>
    
    <div class="d-none d-lg-block" style="min-width: 180px;">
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
