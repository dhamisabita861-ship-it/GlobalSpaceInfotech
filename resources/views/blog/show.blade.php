@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', Str::limit($post->excerpt ?: strip_tags($post->content), 155))
@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:image" content="{{ $post->featured_image_url }}">
    <meta property="article:published_time" content="{{ optional($post->published_at)->toIso8601String() }}">
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 45) }}</li>
                </ol>
            </nav>
            <div class="mt-3">
                <span class="chip">{{ $post->category->name ?? 'Article' }}</span>
            </div>
            <h1 class="mt-3">{{ $post->title }}</h1>
            <div class="post-meta mt-3">
                <span><i class="bi bi-person me-1"></i>{{ $post->author ?: 'GlobalSpaceInfotech' }}</span>
                <span><i class="bi bi-calendar3 me-1"></i>{{ optional($post->published_at)->format('F j, Y') }}</span>
                <span><i class="bi bi-clock me-1"></i>{{ max(1, ceil(str_word_count(strip_tags($post->content)) / 200)) }} min read</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="media-cover mb-4">

                    <div class="prose">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    <div class="border-top mt-4 pt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->author ?: 'GlobalSpaceInfotech') }}&background=eef2ff&color=4f46e5" alt="{{ $post->author }}" class="avatar">
                            <div>
                                <div class="fw-semibold small">{{ $post->author ?: 'GlobalSpaceInfotech' }}</div>
                                <div class="text-muted small">{{ optional($post->category)->name }}</div>
                            </div>
                        </div>
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>All articles</a>
                    </div>
                </div>

                <aside class="col-lg-4">
                    <div class="admin-card p-4 mb-4">
                        <h2 class="h6 mb-2">Enjoyed this article?</h2>
                        <p class="small text-muted">Subscribe for occasional insights from our team.</p>
                        <form action="{{ route('newsletter.store') }}" method="POST">
                            @csrf
                            <input type="email" name="email" class="form-control mb-2" placeholder="you@example.com" required aria-label="Email">
                            <button class="btn btn-primary w-100" type="submit">Subscribe</button>
                        </form>
                        @error('email')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="admin-card p-4">
                            <h2 class="h6 mb-3">Related articles</h2>
                            <div class="d-grid gap-3">
                                @foreach ($related as $item)
                                    <a href="{{ route('blog.show', $item) }}" class="d-flex gap-3 text-reset">
                                        <img src="{{ $item->featured_image_url }}" alt="{{ $item->title }}" style="width:64px;height:52px;object-fit:cover;border-radius:8px" loading="lazy">
                                        <span class="small fw-semibold">{{ Str::limit($item->title, 55) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
