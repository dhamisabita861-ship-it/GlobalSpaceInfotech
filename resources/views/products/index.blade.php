@extends('layouts.app')

@section('title', 'Products')
@section('meta_description', 'Discover GlobalSpaceInfotech products for CRM, invoicing, content management, helpdesk, analytics and HR teams.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
            <h1>Software that works out of the box.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                Our product suite helps teams manage customers, content, support and operations
                without unnecessary complexity.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-lift h-100">
                            <div class="card-media">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                            </div>
                            <div class="card-body-lg">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h2 class="fs-5 mb-0">{{ $product->name }}</h2>
                                    <span class="fw-bold text-primary">${{ number_format((float) $product->price, 0) }}</span>
                                </div>
                                <p>{{ Str::limit($product->short_description, 105) }}</p>
                                <a href="{{ route('products.show', $product) }}" class="small fw-semibold text-primary mt-2 d-inline-block">View details <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-box"></i></div>
                        <h2 class="fs-5">No products available yet</h2>
                        <p class="text-muted">Please check back soon.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </section>
@endsection
