@extends('layouts.app')

@section('title', $project->name)
@section('meta_description', Str::limit($project->description ?: $project->name, 155))
@push('meta')
    <meta property="og:image" content="{{ $project->image_url }}">
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $project->name }}</li>
                </ol>
            </nav>
            <span class="eyebrow mt-3"><i class="bi bi-kanban"></i> {{ $project->category ?: 'Case study' }}</span>
            <h1>{{ $project->name }}</h1>
            <p class="text-muted mb-0" style="max-width:680px">
                {{ Str::limit($project->description, 180) }}
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <img src="{{ $project->image_url }}" alt="{{ $project->name }}" class="media-cover mb-5">

            <div class="row g-5">
                <div class="col-lg-8">
                    <h2 class="h5 mb-3">Project overview</h2>
                    <div class="prose">
                        {!! nl2br(e($project->description)) !!}
                    </div>

                    @if (! empty($project->technologies_list))
                        <h2 class="h5 mt-4 mb-3">Technologies used</h2>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($project->technologies_list as $tech)
                                <span class="badge text-bg-light border px-3 py-2">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="col-lg-4">
                    <div class="admin-card p-4">
                        <h2 class="h6 mb-3">Project details</h2>
                        <dl class="row small mb-0">
                            <dt class="col-5 text-muted fw-normal">Client</dt>
                            <dd class="col-7">{{ optional($project->customer)->company_name ?? 'Confidential' }}</dd>

                            <dt class="col-5 text-muted fw-normal">Category</dt>
                            <dd class="col-7">{{ $project->category ?: '—' }}</dd>

                            <dt class="col-5 text-muted fw-normal">Completed</dt>
                            <dd class="col-7">{{ optional($project->completion_date)->format('M Y') ?? 'Ongoing' }}</dd>
                        </dl>

                        @if ($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-primary w-100 mt-3">
                                Visit project <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        @endif
                        <a href="{{ route('contact.index') }}" class="btn btn-outline-primary w-100 mt-2">Discuss a similar project</a>
                    </div>
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-5 pt-4 border-top">
                    <h2 class="section-title fs-4 mb-4">More projects</h2>
                    <div class="row g-4">
                        @foreach ($related as $item)
                            <div class="col-md-4">
                                <a href="{{ route('projects.show', $item) }}" class="card-lift d-block h-100 text-reset">
                                    <div class="card-media"><img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy"></div>
                                    <div class="card-body-lg">
                                        <span class="chip mb-2">{{ $item->category ?: 'Project' }}</span>
                                        <h3 class="fs-6">{{ $item->name }}</h3>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
