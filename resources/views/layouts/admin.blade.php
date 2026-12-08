<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-body">
    <div class="admin-shell">
        @php
            try {
                $navUnread = \App\Models\ContactMessage::unread()->count();
                $navPending = \App\Models\Feedback::where('status', 'pending')->count();
            } catch (\Throwable $e) {
                $navUnread = 0;
                $navPending = 0;
            }
        @endphp

        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <span class="brand-mark">B</span>
                <span>GlobalSpace Admin</span>
            </a>

            <div class="nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-label">Content</div>
            <a href="{{ route('admin.services.index') }}" class="side-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> Services</a>
            <a href="{{ route('admin.products.index') }}" class="side-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Products</a>
            <a href="{{ route('admin.projects.index') }}" class="side-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"><i class="bi bi-kanban"></i> Projects</a>
            <a href="{{ route('admin.customers.index') }}" class="side-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="bi bi-buildings"></i> Customers</a>
            <a href="{{ route('admin.team.index') }}" class="side-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Team</a>

            <div class="nav-label">Blog</div>
            <a href="{{ route('admin.blog-posts.index') }}" class="side-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Posts</a>
            <a href="{{ route('admin.blog-categories.index') }}" class="side-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a>

            <div class="nav-label">Engagement</div>
            <a href="{{ route('admin.messages.index') }}" class="side-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Messages
                @if ($navUnread > 0)<span class="badge text-bg-danger ms-auto">{{ $navUnread }}</span>@endif
            </a>
            <a href="{{ route('admin.feedback.index') }}" class="side-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i> Feedback
                @if ($navPending > 0)<span class="badge text-bg-warning ms-auto">{{ $navPending }}</span>@endif
            </a>
            <a href="{{ route('admin.newsletter.index') }}" class="side-link {{ request()->routeIs('admin.newsletter.*') ? 'active' : '' }}"><i class="bi bi-send"></i> Newsletter</a>

            <div class="nav-label">Access</div>
            <a href="{{ route('admin.users.index') }}" class="side-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Users</a>

            <div class="nav-label">Site</div>
            <a href="{{ route('home') }}" class="side-link" target="_blank" rel="noopener"><i class="bi bi-globe2"></i> View website</a>
        </aside>

        <div class="sidebar-backdrop"></div>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="btn btn-light btn-sm d-lg-none" type="button" data-sidebar-toggle aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div class="fw-semibold d-none d-sm-block">@yield('title', 'Admin')</div>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-light btn-sm d-none d-md-inline-flex" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Website
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="avatar" style="width:24px;height:24px">
                            <span class="d-none d-sm-inline">{{ Str::limit(auth()->user()->name, 18) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>My profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe2 me-2"></i>Public website</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="admin-content">
                @if (session('success') || session('error'))
                    <div class="mb-3">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert" data-auto-dismiss>
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-auto-dismiss>
                                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
