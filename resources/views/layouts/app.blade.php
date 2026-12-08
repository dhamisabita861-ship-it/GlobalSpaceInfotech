<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = trim($__env->yieldContent('title'));
        $metaTitle = $pageTitle !== '' ? $pageTitle.' | '.config('app.name') : config('app.name').' — Software, Web & Mobile Development';
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: 'GlobalSpaceInfotech is a full-service software company building web, mobile and cloud products for ambitious teams.';
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @stack('meta')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg site-nav py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark">G</span>
                <span>GlobalSpace<span class="text-primary">Infotech</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto gap-lg-1 mb-3 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}">Team</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('feedback.*') ? 'active' : '' }}" href="{{ route('feedback.index') }}">Feedback</a></li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    <form action="{{ route('search') }}" method="GET" class="d-none d-xl-flex" role="search">
                        <div class="input-group input-group-sm">
                            <input type="search" name="q" class="form-control" placeholder="Search…" value="{{ request('q') }}" aria-label="Search">
                            <button class="btn btn-outline-secondary" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="avatar" style="width:26px;height:26px">
                                <span>{{ Str::limit(auth()->user()->name, 16) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>My profile</a></li>
                                @if (auth()->user()->is_admin)
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('success') || session('error'))
        <div class="container mt-3">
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

    <main>
        @yield('content')
    </main>

    @php
        try {
            $footerServices = \App\Models\Service::active()->orderBy('title')->take(6)->get();
        } catch (\Throwable $e) {
            $footerServices = collect();
        }
    @endphp

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{ route('home') }}" class="footer-brand mb-3">
                        <span class="brand-mark">G</span>
                        <span>GlobalSpaceInfotech</span>
                    </a>
                    <p class="small mb-3" style="color:#94a3b8;max-width:340px">
                        A Kathmandu-based technology company connecting strategy, design and engineering
                        to build dependable digital products for ambitious organisations.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="https://facebook.com" class="social-link" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com" class="social-link" aria-label="Twitter" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://linkedin.com" class="social-link" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a>
                        <a href="https://github.com" class="social-link" aria-label="GitHub" target="_blank" rel="noopener"><i class="bi bi-github"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6>Quick links</h6>
                    <div class="footer-links">
                        <a href="{{ route('about') }}">About us</a>
                        <a href="{{ route('projects.index') }}">Projects</a>
                        <a href="{{ route('customers.index') }}">Customers</a>
                        <a href="{{ route('team.index') }}">Our team</a>
                        <a href="{{ route('blog.index') }}">Blog</a>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <h6>Services</h6>
                    <div class="footer-links">
                        @forelse ($footerServices as $footerService)
                            <a href="{{ route('services.show', $footerService) }}">{{ $footerService->title }}</a>
                        @empty
                            <a href="{{ route('services.index') }}">All services</a>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-3">
                    <h6>Stay in touch</h6>
                    <div class="footer-links mb-3">
                        <a href="mailto:hello@globalspaceinfotech.com"><i class="bi bi-envelope me-2"></i>hello@globalspaceinfotech.com</a>
                        <a href="tel:+97715550199"><i class="bi bi-telephone me-2"></i>+977 1 555 0199</a>
                        <a href="#"><i class="bi bi-geo-alt me-2"></i>Kathmandu, Nepal</a>
                    </div>
                    <form action="{{ route('newsletter.store') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Your email" required aria-label="Email for newsletter">
                        <button class="btn btn-primary btn-sm" type="submit" aria-label="Subscribe"><i class="bi bi-send"></i></button>
                    </form>
                    @error('email')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <div class="d-flex gap-3">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                    <a href="{{ route('sitemap') }}">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
