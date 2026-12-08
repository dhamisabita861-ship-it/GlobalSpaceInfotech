@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Practical articles from GlobalSpaceInfotech about web development, mobile apps, cloud, design and business technology.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
                </ol>
            </nav>
            <h1>Notes, ideas and practical guides.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                Lessons from building software, designing experiences and helping teams grow.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    @if ($search)
                        <p class="small text-muted mb-3">Showing results for <strong>{{ $search }}</strong></p>
                    @endif

                    @if ($category)
                        <p class="small text-muted mb-3">Filtered by category <strong>{{ $category }}</strong></p>
                    @endif

                    <div class="row g-4">
                        @forelse ($posts as $post)
                            <div class="col-md-6">
                                <a href="{{ route('blog.show', $post) }}" class="card-lift d-block h-100 text-reset">
                                    <div class="card-media"><img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy"></div>
                                    <div class="card-body-lg">
                                        <div class="post-meta mb-2">
                                            <span class="chip">{{ $post->category->name ?? 'Article' }}</span>
                                            <span><i class="bi bi-calendar3 me-1"></i>{{ optional($post->published_at)->format('M j, Y') }}</span>
                                        </div>
                                        <h2 class="fs-5">{{ $post->title }}</h2>
                                        <p>{{ Str::limit($post->excerpt, 110) }}</p>
                                        <span class="small fw-semibold text-primary mt-2 d-inline-block">Read article <i class="bi bi-arrow-right"></i></span>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <div class="icon-badge mx-auto mb-3"><i class="bi bi-journal"></i></div>
                                <h2 class="fs-5">No articles found</h2>
                                <p class="text-muted">Try a different search or category.</p>
                                <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">Reset filters</a>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">{{ $posts->links() }}</div>
                </div>

                <aside class="col-lg-4">
                    <div class="admin-card p-4 mb-4">
                        <h2 class="h6 mb-3">Search articles</h2>
                        <form action="{{ route('blog.index') }}" method="GET" class="d-flex gap-2">
                            <input type="search" name="q" class="form-control" value="{{ $search }}" placeholder="Search…" aria-label="Search blog">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                        </form>
                    </div>

                    <div class="admin-card p-4 mb-4">
                        <h2 class="h6 mb-3">Categories</h2>
                        <div class="d-grid gap-2">
                            <a href="{{ route('blog.index') }}" class="d-flex justify-content-between small text-reset {{ ! $category ? 'fw-bold text-primary' : '' }}">
                                <span>All categories</span>
                                <span class="text-muted">{{ $posts->total() }}</span>
                            </a>
                            @foreach ($categories as $item)
                                <a href="{{ route('blog.index', ['category' => $item->slug]) }}"
                                   class="d-flex justify-content-between small text-reset {{ $category === $item->slug ? 'fw-bold text-primary' : '' }}">
                                    <span>{{ $item->name }}</span>
                                    <span class="text-muted">{{ $item->posts_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="admin-card p-4">
                        <h2 class="h6 mb-2">Get our newsletter</h2>
                        <p class="small text-muted">Occasional notes on design, engineering and product. No spam.</p>
                        <form action="{{ route('newsletter.store') }}" method="POST">
                            @csrf
                            <input type="email" name="email" class="form-control mb-2" placeholder="you@example.com" required aria-label="Email">
                            <button class="btn btn-primary w-100" type="submit">Subscribe</button>
                        </form>
                        @error('email')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
