@extends('layouts.app')

@section('title', $user->username . ' - Profile')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item"><a href="{{ route('forum.members') }}">Members</a></li>
        <li class="breadcrumb-item active">{{ $user->username }}</li>
    </ol>
</nav>

<!-- Profile Header -->
<div class="card-forum mb-4">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-3 text-center mb-4 mb-md-0">
                <div class="position-relative d-inline-block">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="avatar-xl mb-3">
                    @if($user->isOnline())
                        <span class="online-indicator" style="width: 16px; height: 16px; bottom: 15px; right: 5px;"></span>
                    @endif
                </div>
                <h3 class="mb-1">{{ $user->username }}</h3>
                @if($user->custom_title)
                    <div class="text-muted mb-2">{{ $user->custom_title }}</div>
                @endif
                <span class="user-title" style="background-color: {{ $user->userGroup->banner_css_class ?? '#6c757d' }}; color: white;">
                    {{ $user->userGroup->title ?? 'Member' }}
                </span>
            </div>
            <div class="col-md-9">
                <div class="row g-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-value">{{ number_format($user->message_count) }}</div>
                            <div class="stat-label">Messages</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-value">{{ number_format($user->reaction_score) }}</div>
                            <div class="stat-label">Reaction Score</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-value">{{ number_format($user->trophy_points) }}</div>
                            <div class="stat-label">Trophy Points</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-value">{{ $user->register_date ? \Carbon\Carbon::createFromTimestamp($user->register_date)->format('M Y') : 'N/A' }}</div>
                            <div class="stat-label">Joined</div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4" style="border-color: var(--xf-border);">
                
                <div class="row">
                    @if($user->profile && $user->profile->location)
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-map-marker-alt text-muted me-2"></i>
                        <span class="text-muted">Location:</span> {{ $user->profile->location }}
                    </div>
                    @endif
                    @if($user->profile && $user->profile->website)
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-globe text-muted me-2"></i>
                        <span class="text-muted">Website:</span> 
                        <a href="{{ $user->profile->website }}" target="_blank" rel="nofollow">{{ $user->profile->website }}</a>
                    </div>
                    @endif
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-clock text-muted me-2"></i>
                        <span class="text-muted">Last seen:</span> 
                        {{ $user->last_activity ? \Carbon\Carbon::createFromTimestamp($user->last_activity)->diffForHumans() : 'Never' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="fas fa-birthday-cake text-muted me-2"></i>
                        <span class="text-muted">Birthday:</span> 
                        {{ $user->profile && $user->profile->dob_day ? $user->profile->dob_month . '/' . $user->profile->dob_day : 'Not specified' }}
                    </div>
                </div>
                
                @auth
                    @if(Auth::id() !== $user->user_id)
                    <div class="mt-4">
                        <a href="{{ route('conversations.create') }}?recipient={{ $user->username }}" class="btn btn-forum">
                            <i class="fas fa-envelope me-2"></i>Start Conversation
                        </a>
                    </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
@if($user->profile && $user->profile->about)
<div class="card-forum mb-4">
    <div class="card-header-forum">
        <i class="fas fa-user me-2"></i>About {{ $user->username }}
    </div>
    <div class="card-body p-4">
        {!! nl2br(e($user->profile->about)) !!}
    </div>
</div>
@endif

<!-- Signature -->
@if($user->profile && $user->profile->signature)
<div class="card-forum mb-4">
    <div class="card-header-forum">
        <i class="fas fa-signature me-2"></i>Signature
    </div>
    <div class="card-body p-4">
        {!! nl2br(e($user->profile->signature)) !!}
    </div>
</div>
@endif

<div class="row">
    <!-- Recent Threads -->
    <div class="col-lg-6 mb-4">
        <div class="card-forum h-100">
            <div class="card-header-forum">
                <i class="fas fa-comments me-2"></i>Recent Threads
            </div>
            <div class="card-body p-0">
                @forelse($recentThreads as $thread)
                <div class="thread-item">
                    <a href="{{ route('thread.show', [$thread->thread_id, Str::slug($thread->title)]) }}" class="thread-title">
                        {{ Str::limit($thread->title, 50) }}
                    </a>
                    <div class="text-muted small mt-1">
                        <i class="fas fa-folder me-1"></i>{{ $thread->node->title ?? 'Unknown' }}
                        <span class="mx-2">•</span>
                        {{ \Carbon\Carbon::createFromTimestamp($thread->post_date)->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-comments fa-2x mb-3 d-block"></i>
                    No threads yet
                </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Recent Posts -->
    <div class="col-lg-6 mb-4">
        <div class="card-forum h-100">
            <div class="card-header-forum">
                <i class="fas fa-comment me-2"></i>Recent Posts
            </div>
            <div class="card-body p-0">
                @forelse($recentPosts as $post)
                <div class="thread-item">
                    <a href="{{ route('thread.show', [$post->thread->thread_id ?? 0, Str::slug($post->thread->title ?? '')]) }}" class="thread-title">
                        {{ Str::limit($post->thread->title ?? 'Unknown Thread', 50) }}
                    </a>
                    <div class="text-muted small mt-1">
                        {{ Str::limit(strip_tags($post->message), 80) }}
                    </div>
                    <div class="text-muted small mt-1">
                        {{ \Carbon\Carbon::createFromTimestamp($post->post_date)->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-comment fa-2x mb-3 d-block"></i>
                    No posts yet
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Trophies -->
@if($user->trophies && $user->trophies->count() > 0)
<div class="card-forum">
    <div class="card-header-forum">
        <i class="fas fa-trophy me-2"></i>Trophies
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($user->trophies as $trophy)
            <div class="col-md-4">
                <div class="d-flex align-items-center p-3 rounded" style="background-color: var(--xf-dark);">
                    <div class="me-3">
                        <i class="fas fa-trophy fa-2x text-warning"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $trophy->trophy_title }}</div>
                        <div class="text-muted small">{{ $trophy->trophy_points }} points</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
