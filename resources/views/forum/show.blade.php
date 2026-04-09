@extends('layouts.app')

@section('title', $node->title)

@section('content')
<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}"><i class="fas fa-home"></i> Forums</a></li>
        @foreach($breadcrumbs as $crumb)
            @if($crumb['url'])
                <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a></li>
            @else
                <li class="breadcrumb-item active">{{ $crumb['title'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>

<div class="row">
    <div class="col-lg-9">
        <!-- Forum Header -->
        <div class="card-forum mb-4">
            <div class="card-header-forum d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-comments me-2"></i>{{ $node->title }}
                </div>
                @auth
                    @if($forum->allow_posting)
                        <a href="{{ route('thread.create', $node->node_id) }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus me-1"></i>Post Thread
                        </a>
                    @endif
                @endauth
            </div>
            
            @if($node->description)
                <div class="p-3 border-bottom" style="border-color: var(--xf-border) !important;">
                    <p class="mb-0 text-muted">{{ $node->description }}</p>
                </div>
            @endif
        </div>
        
        <!-- Subforums -->
        @if($subforums->count() > 0)
            <div class="card-forum mb-4">
                <div class="p-3 border-bottom" style="background-color: var(--xf-dark); border-color: var(--xf-border) !important;">
                    <i class="fas fa-folder me-2"></i>Sub-Forums
                </div>
                @foreach($subforums as $subforum)
                    <div class="forum-item d-flex align-items-center">
                        <div class="forum-icon me-3">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="flex-grow-1">
                            <a href="{{ route('forum.show', [$subforum->node_id, Str::slug($subforum->title)]) }}" class="forum-title">
                                {{ $subforum->title }}
                            </a>
                            @if($subforum->description)
                                <div class="forum-description">{{ $subforum->description }}</div>
                            @endif
                        </div>
                        <div class="forum-stats text-center px-3 d-none d-md-block">
                            <div class="fw-bold">{{ number_format($subforum->forum->discussion_count ?? 0) }}</div>
                            <small class="text-muted">Threads</small>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
        <!-- Sticky Threads -->
        @if($stickyThreads->count() > 0)
            <div class="card-forum mb-4">
                <div class="p-3 border-bottom" style="background-color: var(--xf-dark); border-color: var(--xf-border) !important;">
                    <i class="fas fa-thumbtack me-2 text-warning"></i>Sticky Threads
                </div>
                @foreach($stickyThreads as $thread)
                    @include('forum.partials.thread-item', ['thread' => $thread, 'isSticky' => true])
                @endforeach
            </div>
        @endif
        
        <!-- Regular Threads -->
        <div class="card-forum">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--xf-dark); border-color: var(--xf-border) !important;">
                <span><i class="fas fa-list me-2"></i>Threads</span>
                <span class="text-muted small">{{ $threads->total() }} threads</span>
            </div>
            
            @forelse($threads as $thread)
                @include('forum.partials.thread-item', ['thread' => $thread, 'isSticky' => false])
            @empty
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-inbox fa-2x mb-3"></i>
                    <p class="mb-0">No threads in this forum yet.</p>
                    @auth
                        <a href="{{ route('thread.create', $node->node_id) }}" class="btn btn-forum mt-3">
                            <i class="fas fa-plus me-1"></i>Start the first thread
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $threads->links() }}
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-3">
        <div class="stats-box mb-4">
            <h6 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Forum Info</h6>
            <ul class="list-unstyled mb-0">
                <li class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--xf-border) !important;">
                    <span class="text-muted">Threads</span>
                    <span class="fw-bold">{{ number_format($forum->discussion_count) }}</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--xf-border) !important;">
                    <span class="text-muted">Messages</span>
                    <span class="fw-bold">{{ number_format($forum->message_count) }}</span>
                </li>
                <li class="d-flex justify-content-between py-2">
                    <span class="text-muted">Last Post</span>
                    <span class="small">{{ $forum->last_post_date > 0 ? $forum->last_post_date_formatted : 'Never' }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
