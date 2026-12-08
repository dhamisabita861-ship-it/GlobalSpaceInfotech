@extends('layouts.app')

@section('title', 'Projects & Portfolio')
@section('meta_description', 'Browse GlobalSpaceInfotech projects across web applications, mobile apps, e-commerce, cloud platforms and enterprise software.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Projects</li>
                </ol>
            </nav>
            <h1>Work we are proud of.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                A selection of products and platforms we have designed and built with our clients.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="d-flex flex-wrap gap-2 mb-4">
                <button type="button" class="btn btn-primary active" data-filter="all">All projects</button>
                @foreach ($categories as $category)
                    <button type="button" class="btn btn-outline-primary" data-filter="{{ $category }}">{{ $category }}</button>
                @endforeach
            </div>

            <div class="row g-4">
                @forelse ($projects as $project)
                    <div class="col-md-6 col-lg-4" data-category-item="{{ $project->category }}">
                        <a href="{{ route('projects.show', $project) }}" class="card-lift d-block h-100 text-reset">
                            <div class="card-media">
                                <img src="{{ $project->image_url }}" alt="{{ $project->name }}" loading="lazy">
                            </div>
                            <div class="card-body-lg">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <span class="chip">{{ $project->category ?: 'Project' }}</span>
                                    @if ($project->completion_date)
                                        <span class="small text-muted">{{ $project->completion_date->format('Y') }}</span>
                                    @endif
                                </div>
                                <h2 class="fs-5">{{ $project->name }}</h2>
                                <p>{{ Str::limit($project->description, 100) }}</p>
                                <div class="d-flex flex-wrap gap-1 mt-3">
                                    @foreach (array_slice($project->technologies_list, 0, 3) as $tech)
                                        <span class="badge text-bg-light border">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-kanban"></i></div>
                        <h2 class="fs-5">No projects yet</h2>
                        <p class="text-muted">Please check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container text-center">
            <span class="eyebrow">Your project next</span>
            <h2 class="section-title">Let’s create something worth sharing.</h2>
            <p class="section-lead mb-4">Tell us about your idea and we will help you turn it into a plan.</p>
            <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Start a conversation</a>
        </div>
    </section>
@endsection
