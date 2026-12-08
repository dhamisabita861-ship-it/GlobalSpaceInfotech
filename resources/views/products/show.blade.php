@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit($product->short_description ?: $product->name, 155))
@push('meta')
    <meta property="og:image" content="{{ $product->image_url }}">
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow mt-3"><i class="bi bi-box-seam"></i> Product</span>
                    <h1>{{ $product->name }}</h1>
                    <p class="text-muted mb-0" style="max-width:680px">{{ $product->short_description }}</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="h3 text-primary mb-0">${{ number_format((float) $product->price, 2) }}</div>
                    <span class="small text-muted">One-time licence</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="media-cover mb-4">

                    <div class="prose">
                        {!! nl2br(e($product->full_description)) !!}
                    </div>

                    @if (! empty($product->features_list))
                        <h2 class="h5 mt-5 mb-3">Key features</h2>
                        <div class="row g-3">
                            @foreach ($product->features_list as $feature)
                                <div class="col-md-6">
                                    <div class="d-flex gap-2 p-3 border rounded-3 h-100">
                                        <i class="bi bi-check-circle-fill text-primary mt-1"></i>
                                        <span class="small">{{ $feature }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="col-lg-4">
                    <div class="admin-card p-4 mb-4">
                        <h2 class="h6 mb-2">Interested in {{ $product->name }}?</h2>
                        <p class="small text-muted">Request a demo or ask us how the product fits your workflow.</p>
                        <a href="{{ route('contact.index') }}" class="btn btn-primary w-100 mb-2">Request a demo</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">Browse products</a>
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="admin-card p-4">
                            <h2 class="h6 mb-3">More products</h2>
                            <div class="d-grid gap-3">
                                @foreach ($related as $item)
                                    <a href="{{ route('products.show', $item) }}" class="d-flex justify-content-between align-items-center text-reset">
                                        <span class="small fw-semibold">{{ $item->name }}</span>
                                        <span class="small text-primary">${{ number_format((float) $item->price, 0) }}</span>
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
