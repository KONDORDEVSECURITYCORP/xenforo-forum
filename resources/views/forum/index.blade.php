@extends('layouts.app')

@section('title', 'Forum Home')

@section('content')
<div class="row">
    <!-- Main Content -->
    <div class="col-lg-9">
        @foreach($nodes as $category)
            <div class="card-forum mb-4">
                <div class="card-header-forum d-flex align-items-center">
                    <i class="fas fa-folder-open me-2"></i>
                    {{ $category->title }}
                </div>
                
                @if($category->children->count() > 0)
                    @foreach($category->children as $child)
                        @if($child->isForum() && $child->forum)
                            <div class="forum-item d-flex align-items-center">
                                <div class="forum-icon {{ $child->forum->last_post_date > (time() - 86400) ? 'unread' : '' }} me-3">
                                    <i class="fas fa-comments"></i>
                                </div>
                                
                                <div class="flex-grow-1">
                                    <a href="{{ route('forum.show', [$child->node_id, Str::slug($child->title)]) }}" class="forum-title">
                                        {{ $child->title }}
                                    </a>
                                    @if($child->description)
                                        <div class="forum-description">{{ $child->description }}</div>
                                    @endif
                                </div>
                                
                                <div class="forum-stats text-center px-3 d-none d-md-block" style="min-width: 100px;">
                                    <div class="fw-bold">{{ number_format($child->forum->discussion_count) }}</div>
                                    <small class="text-muted">Threads</small>
                                </div>
                                
                                <div class="forum-stats text-center px-3 d-none d-md-block" style="min-width: 100px;">
                                    <div class="fw-bold">{{ number_format($child->forum->message_count) }}</div>
                                    <small class="text-muted">Messages</small>
                                </div>
                                
                                <div class="d-none d-lg-block" style="min-width: 200px;">
                                    @if($child->forum->last_post_date > 0)
                                        <div class="d-flex align-items-center">
                                            @if($child->forum->lastPostUser)
                                                <img src="{{ $child->forum->lastPostUser->avatar_url }}" alt="" class="avatar-sm me-2">
                                            @endif
                                            <div>
                                                <a href="#" class="text-decoration-none small">{{ Str::limit($child->forum->last_thread_title, 30) }}</a>
                                                <div class="text-muted small">
                                                    {{ $child->forum->last_post_date_formatted }}
                                                    <br>by {{ $child->forum->last_post_username }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small">No posts yet</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="forum-item text-muted">
                        <i class="fas fa-info-circle me-2"></i>No forums in this category
                    </div>
                @endif
            </div>
        @endforeach
        
        @if($nodes->isEmpty())
            <div class="card-forum">
                <div class="card-body text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h5>Welcome to the Forum</h5>
                    <p class="text-muted">No forums have been created yet.</p>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-3">
        <!-- Forum Statistics -->
        <div class="stats-box mb-4">
            <h6 class="mb-3"><i class="fas fa-chart-bar me-2 text-primary"></i>Forum Statistics</h6>
            <div class="row g-2">
                <div class="col-6">
                    <div class="stat-item">
                        <div class="stat-value">{{ number_format($stats['threads']) }}</div>
                        <div class="stat-label">Threads</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-item">
                        <div class="stat-value">{{ number_format($stats['posts']) }}</div>
                        <div class="stat-label">Posts</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-item">
                        <div class="stat-value">{{ number_format($stats['users']) }}</div>
                        <div class="stat-label">Members</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-item">
                        @if($stats['latest_user'])
                            <a href="{{ route('member.show', [$stats['latest_user']->user_id, Str::slug($stats['latest_user']->username)]) }}" class="text-decoration-none">
                                <div class="stat-value" style="font-size: 1rem;">{{ $stats['latest_user']->username }}</div>
                            </a>
                        @else
                            <div class="stat-value">-</div>
                        @endif
                        <div class="stat-label">Latest Member</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Online Users -->
        <div class="stats-box mb-4">
            <h6 class="mb-3"><i class="fas fa-circle text-success me-2"></i>Online Users ({{ $onlineUsers->count() }})</h6>
            @if($onlineUsers->count() > 0)
                <div class="d-flex flex-wrap gap-2">
                    @foreach($onlineUsers->take(20) as $user)
                        <a href="{{ route('member.show', [$user->user_id, Str::slug($user->username)]) }}" 
                           class="text-decoration-none small" 
                           title="{{ $user->username }}"
                           style="{{ $user->userGroup->username_css ?? '' }}">
                            {{ $user->username }}
                        </a>
                    @endforeach
                    @if($onlineUsers->count() > 20)
                        <span class="text-muted small">and {{ $onlineUsers->count() - 20 }} more...</span>
                    @endif
                </div>
            @else
                <p class="text-muted small mb-0">No users online</p>
            @endif
        </div>
        
        <!-- Share -->
        <div class="stats-box">
            <h6 class="mb-3"><i class="fas fa-share-alt me-2 text-primary"></i>Share</h6>
            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-twitter"></i></a>
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-facebook"></i></a>
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-reddit"></i></a>
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fas fa-link"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
