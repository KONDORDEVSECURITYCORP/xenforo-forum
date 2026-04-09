@extends('layouts.app')

@section('title', 'Alerts')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="breadcrumb-forum">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forums</a></li>
        <li class="breadcrumb-item active">Alerts</li>
    </ol>
</nav>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="card-forum">
            <div class="card-body p-0">
                <div class="p-4 text-center border-bottom" style="border-color: var(--xf-border) !important;">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="avatar-lg mb-3">
                    <h5 class="mb-1">{{ Auth::user()->username }}</h5>
                    <span class="text-muted">{{ Auth::user()->email }}</span>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('account') }}">
                        <i class="fas fa-user me-2"></i>Account Details
                    </a>
                    <a class="nav-link" href="{{ route('account.password') }}">
                        <i class="fas fa-lock me-2"></i>Password
                    </a>
                    <a class="nav-link active" href="{{ route('alerts') }}">
                        <i class="fas fa-bell me-2"></i>Alerts
                        @if(Auth::user()->alerts_unread > 0)
                            <span class="badge bg-danger ms-2">{{ Auth::user()->alerts_unread }}</span>
                        @endif
                    </a>
                    <a class="nav-link" href="{{ route('conversations.index') }}">
                        <i class="fas fa-envelope me-2"></i>Conversations
                    </a>
                    <a class="nav-link" href="{{ route('member.show', [Auth::id(), Str::slug(Auth::user()->username)]) }}">
                        <i class="fas fa-eye me-2"></i>View Profile
                    </a>
                </nav>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="card-forum">
            <div class="card-header-forum d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bell me-2"></i>Alerts</span>
                @if($alerts->count() > 0)
                <form action="{{ route('alerts.mark-read') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-check-double me-1"></i>Mark All Read
                    </button>
                </form>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($alerts as $alert)
                <div class="thread-item {{ $alert->read_date == 0 ? 'bg-opacity-10 bg-primary' : '' }}">
                    <div class="d-flex">
                        <div class="me-3">
                            @if($alert->user)
                                <img src="{{ $alert->user->avatar_url }}" alt="" class="avatar">
                            @else
                                <div class="avatar d-flex align-items-center justify-content-center" style="background-color: var(--xf-primary);">
                                    <i class="fas fa-bell text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    @if($alert->user)
                                        <a href="{{ route('member.show', [$alert->user->user_id, Str::slug($alert->user->username)]) }}" class="fw-bold text-decoration-none">
                                            {{ $alert->user->username }}
                                        </a>
                                    @else
                                        <span class="fw-bold">System</span>
                                    @endif
                                    
                                    @switch($alert->action)
                                        @case('like')
                                            <span class="text-muted">liked your post</span>
                                            @break
                                        @case('quote')
                                            <span class="text-muted">quoted your post</span>
                                            @break
                                        @case('mention')
                                            <span class="text-muted">mentioned you</span>
                                            @break
                                        @case('reply')
                                            <span class="text-muted">replied to your thread</span>
                                            @break
                                        @case('follow')
                                            <span class="text-muted">is now following you</span>
                                            @break
                                        @case('trophy')
                                            <span class="text-muted">You earned a trophy</span>
                                            @break
                                        @default
                                            <span class="text-muted">{{ $alert->action }}</span>
                                    @endswitch
                                </div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::createFromTimestamp($alert->event_date)->diffForHumans() }}
                                </small>
                            </div>
                            @if($alert->extra_data)
                                @php $extra = json_decode($alert->extra_data, true); @endphp
                                @if(isset($extra['title']))
                                    <div class="mt-1">
                                        <a href="#" class="text-decoration-none">{{ $extra['title'] }}</a>
                                    </div>
                                @endif
                            @endif
                        </div>
                        @if($alert->read_date == 0)
                            <div class="ms-2">
                                <span class="badge bg-primary">New</span>
                            </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-bell-slash fa-3x mb-3 d-block"></i>
                    <h5>No Alerts</h5>
                    <p class="mb-0">You don't have any alerts yet.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        @if($alerts->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $alerts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
