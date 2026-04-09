@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="card-forum">
    <div class="card-header-forum d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2"></i>Members</span>
        <span class="badge bg-light text-dark">{{ $users->total() }} members</span>
    </div>
    
    <div class="p-3 border-bottom d-flex gap-2 flex-wrap" style="background-color: var(--xf-dark); border-color: var(--xf-border) !important;">
        <span class="text-muted me-2">Sort by:</span>
        <a href="{{ route('forum.members', ['sort' => 'username', 'order' => 'asc']) }}" 
           class="btn btn-sm {{ $sort == 'username' ? 'btn-forum' : 'btn-outline-secondary' }}">
            <i class="fas fa-sort-alpha-down me-1"></i>Username
        </a>
        <a href="{{ route('forum.members', ['sort' => 'register_date', 'order' => 'desc']) }}" 
           class="btn btn-sm {{ $sort == 'register_date' ? 'btn-forum' : 'btn-outline-secondary' }}">
            <i class="fas fa-calendar me-1"></i>Join Date
        </a>
        <a href="{{ route('forum.members', ['sort' => 'message_count', 'order' => 'desc']) }}" 
           class="btn btn-sm {{ $sort == 'message_count' ? 'btn-forum' : 'btn-outline-secondary' }}">
            <i class="fas fa-comment me-1"></i>Messages
        </a>
        <a href="{{ route('forum.members', ['sort' => 'reaction_score', 'order' => 'desc']) }}" 
           class="btn btn-sm {{ $sort == 'reaction_score' ? 'btn-forum' : 'btn-outline-secondary' }}">
            <i class="fas fa-heart me-1"></i>Reactions
        </a>
    </div>
    
    <div class="row g-0">
        @foreach($users as $user)
            <div class="col-md-6 col-lg-4">
                <div class="p-3 border-bottom border-end d-flex align-items-center" style="border-color: var(--xf-border) !important;">
                    <div class="position-relative me-3">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="avatar">
                        @if($user->isOnline())
                            <span class="online-indicator"></span>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <a href="{{ route('member.show', [$user->user_id, Str::slug($user->username)]) }}" 
                           class="fw-bold text-decoration-none d-block"
                           style="{{ $user->userGroup->username_css ?? '' }}">
                            {{ $user->username }}
                        </a>
                        @if($user->userGroup)
                            <small class="text-muted">{{ $user->userGroup->user_title ?: $user->userGroup->title }}</small>
                        @endif
                        <div class="text-muted small mt-1">
                            <span><i class="fas fa-comment me-1"></i>{{ number_format($user->message_count) }}</span>
                            <span class="ms-2"><i class="fas fa-heart me-1"></i>{{ number_format($user->reaction_score) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="mt-4">
    {{ $users->appends(['sort' => $sort, 'order' => $order])->links() }}
</div>
@endsection
