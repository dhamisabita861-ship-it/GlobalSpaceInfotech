@extends('layouts.app')

@section('title', $service->title)
@section('meta_description', Str::limit($service->short_description ?: $service->title, 155))
@push('meta')
    <meta property="og:image" content="{{ $service->image_url }}">
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Services</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>
                </ol>
            </nav>
            <span class="eyebrow mt-3"><i class="bi {{ $service->icon ?: 'bi-gear' }}"></i> Service</span>
            <h1>{{ $service->title }}</h1>
            <p class="text-muted mb-0" style="max-width:680px">{{ $service->short_description }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="media-cover mb-4">

                    <div class="prose">
                        {!! nl2br(e($service->full_description)) !!}
                    </div>

                    @if (! empty($service->features_list))
                        <h2 class="h5 mt-5 mb-3">What’s included</h2>
                        <div class="row g-3">
                            @foreach ($service->features_list as $feature)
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
                    <div class="admin-card p-4 mb-4" style="position:sticky;top:96px">
                        <h2 class="h6 mb-2">Let’s discuss your project</h2>
                        <p class="small text-muted">Tell us what you are trying to achieve and we will suggest a practical route forward.</p>
                        <a href="{{ route('contact.index') }}" class="btn btn-primary w-100 mb-2">Request a proposal</a>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-primary w-100">See our work</a>
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="admin-card p-4">
                            <h2 class="h6 mb-3">Related services</h2>
                            <div class="d-grid gap-3">
                                @foreach ($related as $item)
                                    <a href="{{ route('services.show', $item) }}" class="d-flex gap-3 align-items-center text-reset">
                                        <span class="icon-badge flex-shrink-0" style="width:38px;height:38px"><i class="bi {{ $item->icon ?: 'bi-gear' }}"></i></span>
                                        <span class="small fw-semibold">{{ $item->title }}</span>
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
