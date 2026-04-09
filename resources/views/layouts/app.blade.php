<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'XenForo Forum') - {{ config('app.name') }}</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --xf-primary: #4a90d9;
            --xf-primary-hover: #3a7bc8;
            --xf-secondary: #6c757d;
            --xf-success: #28a745;
            --xf-danger: #dc3545;
            --xf-warning: #ffc107;
            --xf-info: #17a2b8;
            --xf-dark: #1a1d21;
            --xf-darker: #13161a;
            --xf-card: #212529;
            --xf-card-hover: #2a2e33;
            --xf-border: #373b3e;
            --xf-text: #e9ecef;
            --xf-text-muted: #adb5bd;
            --xf-link: #4a90d9;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--xf-darker);
            color: var(--xf-text);
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar-forum {
            background: linear-gradient(135deg, var(--xf-dark) 0%, #252a30 100%);
            border-bottom: 1px solid var(--xf-border);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--xf-primary) !important;
        }
        
        .nav-link {
            color: var(--xf-text-muted) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--xf-text) !important;
            background-color: rgba(255,255,255,0.05);
        }
        
        .nav-link i {
            margin-right: 0.5rem;
        }
        
        /* Cards */
        .card-forum {
            background-color: var(--xf-card);
            border: 1px solid var(--xf-border);
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        
        .card-forum:hover {
            border-color: var(--xf-primary);
            box-shadow: 0 4px 20px rgba(74, 144, 217, 0.1);
        }
        
        .card-header-forum {
            background: linear-gradient(135deg, var(--xf-primary) 0%, #3a7bc8 100%);
            color: white;
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem 0.75rem 0 0 !important;
            border: none;
        }
        
        /* Forum list items */
        .forum-item {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--xf-border);
            transition: background-color 0.2s ease;
        }
        
        .forum-item:last-child {
            border-bottom: none;
        }
        
        .forum-item:hover {
            background-color: var(--xf-card-hover);
        }
        
        .forum-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--xf-primary) 0%, #3a7bc8 100%);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            flex-shrink: 0;
        }
        
        .forum-icon.unread {
            background: linear-gradient(135deg, var(--xf-success) 0%, #1e7e34 100%);
        }
        
        .forum-title {
            font-weight: 600;
            color: var(--xf-link);
            text-decoration: none;
            font-size: 1.1rem;
        }
        
        .forum-title:hover {
            color: var(--xf-primary-hover);
            text-decoration: underline;
        }
        
        .forum-description {
            color: var(--xf-text-muted);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .forum-stats {
            color: var(--xf-text-muted);
            font-size: 0.8rem;
        }
        
        /* Thread list */
        .thread-item {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--xf-border);
            transition: background-color 0.2s ease;
        }
        
        .thread-item:hover {
            background-color: var(--xf-card-hover);
        }
        
        .thread-title {
            font-weight: 600;
            color: var(--xf-link);
            text-decoration: none;
        }
        
        .thread-title:hover {
            color: var(--xf-primary-hover);
        }
        
        .thread-prefix {
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
            margin-right: 0.5rem;
        }
        
        .thread-sticky {
            background-color: var(--xf-warning);
            color: #000;
        }
        
        /* Avatar */
        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--xf-border);
        }
        
        .avatar-sm {
            width: 32px;
            height: 32px;
        }
        
        .avatar-lg {
            width: 96px;
            height: 96px;
        }
        
        .avatar-xl {
            width: 128px;
            height: 128px;
        }
        
        /* User online indicator */
        .online-indicator {
            width: 12px;
            height: 12px;
            background-color: var(--xf-success);
            border-radius: 50%;
            border: 2px solid var(--xf-card);
            position: absolute;
            bottom: 0;
            right: 0;
        }
        
        /* Buttons */
        .btn-forum {
            background: linear-gradient(135deg, var(--xf-primary) 0%, #3a7bc8 100%);
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .btn-forum:hover {
            background: linear-gradient(135deg, #3a7bc8 0%, #2d6cb5 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(74, 144, 217, 0.3);
        }
        
        .btn-outline-forum {
            border: 1px solid var(--xf-primary);
            color: var(--xf-primary);
            background: transparent;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .btn-outline-forum:hover {
            background-color: var(--xf-primary);
            color: white;
        }
        
        /* Post styles */
        .post-container {
            background-color: var(--xf-card);
            border: 1px solid var(--xf-border);
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .post-header {
            background-color: var(--xf-dark);
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid var(--xf-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .post-body {
            padding: 1.25rem;
        }
        
        .post-content {
            line-height: 1.7;
        }
        
        .post-content blockquote {
            background-color: var(--xf-dark);
            border-left: 4px solid var(--xf-primary);
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        
        .post-footer {
            background-color: var(--xf-dark);
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--xf-border);
        }
        
        .post-user-info {
            text-align: center;
            padding: 1.25rem;
            border-right: 1px solid var(--xf-border);
            min-width: 180px;
        }
        
        .user-title {
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            display: inline-block;
        }
        
        /* Reactions */
        .reaction-btn {
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }
        
        .reaction-btn:hover {
            background-color: var(--xf-card-hover);
            border-color: var(--xf-border);
        }
        
        /* Breadcrumbs */
        .breadcrumb-forum {
            background-color: transparent;
            padding: 0.75rem 0;
            margin-bottom: 1rem;
        }
        
        .breadcrumb-forum .breadcrumb-item a {
            color: var(--xf-link);
            text-decoration: none;
        }
        
        .breadcrumb-forum .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb-forum .breadcrumb-item.active {
            color: var(--xf-text-muted);
        }
        
        /* Stats box */
        .stats-box {
            background-color: var(--xf-card);
            border: 1px solid var(--xf-border);
            border-radius: 0.75rem;
            padding: 1.25rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 0.5rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--xf-primary);
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: var(--xf-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Footer */
        .footer-forum {
            background-color: var(--xf-dark);
            border-top: 1px solid var(--xf-border);
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        /* Pagination */
        .pagination .page-link {
            background-color: var(--xf-card);
            border-color: var(--xf-border);
            color: var(--xf-text);
        }
        
        .pagination .page-link:hover {
            background-color: var(--xf-card-hover);
            border-color: var(--xf-primary);
            color: var(--xf-primary);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--xf-primary);
            border-color: var(--xf-primary);
        }
        
        /* Forms */
        .form-control, .form-select {
            background-color: var(--xf-dark);
            border-color: var(--xf-border);
            color: var(--xf-text);
        }
        
        .form-control:focus, .form-select:focus {
            background-color: var(--xf-dark);
            border-color: var(--xf-primary);
            color: var(--xf-text);
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 217, 0.25);
        }
        
        /* Alerts */
        .alert-forum {
            border-radius: 0.75rem;
            border: none;
        }
        
        /* Dropdown */
        .dropdown-menu {
            background-color: var(--xf-card);
            border-color: var(--xf-border);
        }
        
        .dropdown-item {
            color: var(--xf-text);
        }
        
        .dropdown-item:hover {
            background-color: var(--xf-card-hover);
            color: var(--xf-text);
        }
        
        /* Badge */
        .badge-forum {
            background-color: var(--xf-primary);
            font-weight: 500;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .post-user-info {
                border-right: none;
                border-bottom: 1px solid var(--xf-border);
                min-width: auto;
                padding: 1rem;
            }
            
            .forum-stats {
                display: none;
            }
            
            .navbar-brand {
                font-size: 1.25rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-forum sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('forum.index') }}">
                <i class="fas fa-comments me-2"></i>XenForo
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('forum.index') ? 'active' : '' }}" href="{{ route('forum.index') }}">
                            <i class="fas fa-home"></i>Forums
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('forum.whats-new') ? 'active' : '' }}" href="{{ route('forum.whats-new') }}">
                            <i class="fas fa-bolt"></i>What's New
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('forum.members') ? 'active' : '' }}" href="{{ route('forum.members') }}">
                            <i class="fas fa-users"></i>Members
                        </a>
                    </li>
                </ul>
                
                <!-- Search -->
                <form class="d-flex me-3" action="{{ route('forum.search') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search..." value="{{ request('q') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
                <!-- User Menu -->
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->avatar_url }}" alt="" class="avatar-sm me-2">
                                {{ Auth::user()->username }}
                                @if(Auth::user()->alerts_unread > 0)
                                    <span class="badge bg-danger ms-2">{{ Auth::user()->alerts_unread }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('account') }}"><i class="fas fa-user me-2"></i>Account</a></li>
                                <li><a class="dropdown-item" href="{{ route('conversations.index') }}"><i class="fas fa-envelope me-2"></i>Conversations</a></li>
                                <li><a class="dropdown-item" href="{{ route('alerts') }}"><i class="fas fa-bell me-2"></i>Alerts</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i>Log In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-forum ms-2" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-forum alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-forum alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-forum">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-white mb-3"><i class="fas fa-comments me-2"></i>XenForo Forum</h5>
                    <p class="text-muted mb-0">A modern community forum powered by Laravel and Bootstrap 5.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('forum.index') }}" class="text-muted text-decoration-none">Forums</a></li>
                        <li><a href="{{ route('forum.members') }}" class="text-muted text-decoration-none">Members</a></li>
                        <li><a href="{{ route('forum.whats-new') }}" class="text-muted text-decoration-none">What's New</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white mb-3">Connect</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-muted fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-muted fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-muted fs-5"><i class="fab fa-discord"></i></a>
                        <a href="#" class="text-muted fs-5"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: var(--xf-border);">
            <div class="text-center text-muted">
                <small>&copy; {{ date('Y') }} XenForo Forum. Built with Laravel {{ app()->version() }} & Bootstrap 5.3</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
