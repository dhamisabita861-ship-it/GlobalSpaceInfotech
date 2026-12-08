@extends('layouts.app')

@section('title', $search ? 'Search: '.$search : 'Search')
@section('meta_description', 'Search GlobalSpaceInfotech services, products, projects and blog articles.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Search</li>
                </ol>
            </nav>
            <h1>Search GlobalSpaceInfotech</h1>
            <form action="{{ route('search') }}" method="GET" class="mt-3" role="search">
                <div class="input-group" style="max-width:620px">
                    <input type="search" name="q" class="form-control form-control-lg" value="{{ $search }}" placeholder="Search services, products, projects and articles…" aria-label="Search" required>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if ($search === '')
                <div class="text-center py-5">
                    <div class="icon-badge mx-auto mb-3"><i class="bi bi-search"></i></div>
                    <h2 class="fs-5">Start typing to search</h2>
                    <p class="text-muted">Search across our services, products, projects and blog articles.</p>
                </div>
            @else
                <p class="text-muted mb-4">
                    <strong>{{ $total }}</strong> {{ Str::plural('result', $total) }} for <strong>“{{ $search }}”</strong>
                </p>

                @if ($total === 0)
                    <div class="text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-emoji-neutral"></i></div>
                        <h2 class="fs-5">No matches found</h2>
                        <p class="text-muted">Try a broader term, or browse our <a href="{{ route('services.index') }}">services</a> and <a href="{{ route('blog.index') }}">articles</a>.</p>
                    </div>
                @endif

                @if ($results['services']->isNotEmpty())
                    <h2 class="h5 mb-3"><i class="bi bi-gear me-2 text-primary"></i>Services</h2>
                    <div class="d-grid gap-2 mb-5">
                        @foreach ($results['services'] as $service)
                            <a href="{{ route('services.show', $service) }}" class="admin-card p-3 d-flex justify-content-between align-items-center text-reset">
                                <div>
                                    <div class="fw-semibold">{{ $service->title }}</div>
                                    <div class="small text-muted">{{ Str::limit($service->short_description, 120) }}</div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($results['products']->isNotEmpty())
                    <h2 class="h5 mb-3"><i class="bi bi-box-seam me-2 text-primary"></i>Products</h2>
                    <div class="d-grid gap-2 mb-5">
                        @foreach ($results['products'] as $product)
                            <a href="{{ route('products.show', $product) }}" class="admin-card p-3 d-flex justify-content-between align-items-center text-reset">
                                <div>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="small text-muted">{{ Str::limit($product->short_description, 120) }}</div>
                                </div>
                                <span class="fw-semibold text-primary">${{ number_format((float) $product->price, 0) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($results['projects']->isNotEmpty())
                    <h2 class="h5 mb-3"><i class="bi bi-kanban me-2 text-primary"></i>Projects</h2>
                    <div class="d-grid gap-2 mb-5">
                        @foreach ($results['projects'] as $project)
                            <a href="{{ route('projects.show', $project) }}" class="admin-card p-3 d-flex justify-content-between align-items-center text-reset">
                                <div>
                                    <div class="fw-semibold">{{ $project->name }}</div>
                                    <div class="small text-muted">{{ $project->category }} · {{ Str::limit($project->description, 110) }}</div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($results['posts']->isNotEmpty())
                    <h2 class="h5 mb-3"><i class="bi bi-journal-text me-2 text-primary"></i>Blog articles</h2>
                    <div class="d-grid gap-2">
                        @foreach ($results['posts'] as $post)
                            <a href="{{ route('blog.show', $post) }}" class="admin-card p-3 d-flex justify-content-between align-items-center text-reset">
                                <div>
                                    <div class="fw-semibold">{{ $post->title }}</div>
                                    <div class="small text-muted">{{ optional($post->published_at)->format('M j, Y') }} · {{ optional($post->category)->name }}</div>
                                </div>
                                <i class="bi bi-arrow-right text-muted"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
