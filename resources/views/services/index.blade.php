@extends('layouts.app')

@section('title', 'Services')
@section('meta_description', 'Explore GlobalSpaceInfotech services: web development, mobile apps, software, UI/UX, cloud, databases, consulting, marketing and IT support.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Services</li>
                </ol>
            </nav>
            <h1>Services that move your business forward.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                Whether you need a new product, a modern rebuild or dependable ongoing support,
                our specialists can help at every stage.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('services.show', $service) }}" class="card-lift d-block h-100 text-reset">
                            <div class="card-media">
                                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" loading="lazy">
                            </div>
                            <div class="card-body-lg">
                                <div class="icon-badge mb-3"><i class="bi {{ $service->icon ?: 'bi-gear' }}"></i></div>
                                <h2 class="fs-5">{{ $service->title }}</h2>
                                <p>{{ Str::limit($service->short_description, 115) }}</p>
                                <span class="small fw-semibold text-primary mt-3 d-inline-block">Service details <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-inbox"></i></div>
                        <h2 class="fs-5">No services available yet</h2>
                        <p class="text-muted">Please check back soon.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $services->links() }}</div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow">Not sure where to start?</span>
                    <h2 class="section-title mb-2">Let’s find the right approach together.</h2>
                    <p class="text-muted mb-0">Book a free discovery call and we will help you shape the next step.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Talk to our team</a>
                </div>
            </div>
        </div>
    </section>
@endsection
