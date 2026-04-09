@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item active">Search</li>
    </ol>
</nav>

<!-- Search Form -->
<div class="card-forum mb-4">
    <div class="card-header-forum">
        <i class="fas fa-search me-2"></i>Search Forums
    </div>
    <div class="card-body p-4">
        <form action="{{ route('forum.search') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="q" class="form-control form-control-lg" 
                           value="{{ request('q') }}" placeholder="Search for threads, posts, or members...">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select form-select-lg">
                        <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All Content</option>
                        <option value="threads" {{ request('type') == 'threads' ? 'selected' : '' }}>Threads</option>
                        <option value="posts" {{ request('type') == 'posts' ? 'selected' : '' }}>Posts</option>
                        <option value="members" {{ request('type') == 'members' ? 'selected' : '' }}>Members</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-forum btn-lg w-100">
                        <i class="fas fa-search me-2"></i>Search
                    </button>
                </div>
            </div>
            
            <!-- Advanced Options -->
            <div class="mt-3">
                <a class="text-muted small" data-bs-toggle="collapse" href="#advancedSearch">
                    <i class="fas fa-cog me-1"></i>Advanced Options
                </a>
                <div class="collapse mt-3" id="advancedSearch">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Posted by</label>
                            <input type="text" name="author" class="form-control" value="{{ request('author') }}" placeholder="Username">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Newer than</label>
                            <select name="newer_than" class="form-select">
                                <option value="">Any time</option>
                                <option value="1" {{ request('newer_than') == '1' ? 'selected' : '' }}>Last 24 hours</option>
                                <option value="7" {{ request('newer_than') == '7' ? 'selected' : '' }}>Last week</option>
                                <option value="30" {{ request('newer_than') == '30' ? 'selected' : '' }}>Last month</option>
                                <option value="365" {{ request('newer_than') == '365' ? 'selected' : '' }}>Last year</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sort by</label>
                            <select name="sort" class="form-select">
                                <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Relevance</option>
                                <option value="date" {{ request('sort') == 'date' ? 'selected' : '' }}>Date</option>
                                <option value="replies" {{ request('sort') == 'replies' ? 'selected' : '' }}>Replies</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@if(request('q'))
<!-- Search Results -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">
        <i class="fas fa-list me-2"></i>
        Search Results for "{{ request('q') }}"
        @if(isset($results))
            <span class="text-muted">({{ $results->total() }} found)</span>
        @endif
    </h5>
</div>

<div class="card-forum">
    <div class="card-body p-0">
        @if(isset($results) && $results->count() > 0)
            @foreach($results as $result)
            <div class="thread-item">
                <div class="d-flex">
                    @if(isset($result->avatar_url))
                        <!-- Member Result -->
                        <div class="me-3">
                            <img src="{{ $result->avatar_url }}" alt="" class="avatar">
                        </div>
                        <div class="flex-grow-1">
                            <a href="{{ route('member.show', [$result->user_id, Str::slug($result->username)]) }}" class="thread-title">
                                {{ $result->username }}
                            </a>
                            <div class="text-muted small mt-1">
                                <i class="fas fa-user me-1"></i>Member
                                <span class="mx-2">•</span>
                                {{ number_format($result->message_count) }} messages
                                <span class="mx-2">•</span>
                                Joined {{ \Carbon\Carbon::createFromTimestamp($result->register_date)->format('M Y') }}
                            </div>
                        </div>
                    @elseif(isset($result->thread_id))
                        <!-- Thread Result -->
                        <div class="me-3">
                            <div class="forum-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <a href="{{ route('thread.show', [$result->thread_id, Str::slug($result->title)]) }}" class="thread-title">
                                {{ $result->title }}
                            </a>
                            <div class="text-muted small mt-1">
                                <i class="fas fa-user me-1"></i>{{ $result->username }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::createFromTimestamp($result->post_date)->diffForHumans() }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-comments me-1"></i>{{ $result->reply_count }} replies
                            </div>
                        </div>
                    @elseif(isset($result->post_id))
                        <!-- Post Result -->
                        <div class="me-3">
                            <img src="{{ $result->user->avatar_url ?? '/images/default-avatar.svg' }}" alt="" class="avatar">
                        </div>
                        <div class="flex-grow-1">
                            <a href="{{ route('thread.show', [$result->thread_id, '']) }}#post-{{ $result->post_id }}" class="thread-title">
                                {{ Str::limit($result->thread->title ?? 'Thread', 60) }}
                            </a>
                            <div class="mt-2 p-2 rounded" style="background-color: var(--xf-dark);">
                                {{ Str::limit(strip_tags($result->message), 200) }}
                            </div>
                            <div class="text-muted small mt-2">
                                <i class="fas fa-user me-1"></i>{{ $result->username }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::createFromTimestamp($result->post_date)->diffForHumans() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-search fa-3x mb-3 d-block"></i>
                <h5>No Results Found</h5>
                <p class="mb-0">Try different keywords or check your spelling.</p>
            </div>
        @endif
    </div>
</div>

@if(isset($results) && $results->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $results->appends(request()->query())->links() }}
</div>
@endif

@else
<!-- No Search Query -->
<div class="card-forum">
    <div class="card-body p-5 text-center text-muted">
        <i class="fas fa-search fa-3x mb-3 d-block"></i>
        <h5>Enter a Search Term</h5>
        <p class="mb-0">Use the search box above to find threads, posts, or members.</p>
    </div>
</div>
@endif
@endsection
