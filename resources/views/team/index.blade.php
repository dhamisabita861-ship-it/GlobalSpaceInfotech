@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the strategists, designers and engineers behind GlobalSpaceInfotech.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Team</li>
                </ol>
            </nav>
            <h1>The people behind the work.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                A multidisciplinary team that enjoys solving hard problems and making complex things feel simple.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                @forelse ($team as $member)
                    <div class="col-sm-6 col-lg-4">
                        <div class="card-lift h-100 p-4 text-center d-flex flex-column">
                            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="rounded-circle mx-auto mb-3" style="width:124px;height:124px;object-fit:cover" loading="lazy">
                            <h2 class="fs-6 mb-1">{{ $member->name }}</h2>
                            <p class="small text-primary fw-semibold mb-2">{{ $member->position }}</p>
                            <p class="small text-muted flex-grow-1">{{ Str::limit($member->biography, 130) }}</p>

                            @if (! empty($member->skills_list))
                                <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                                    @foreach (array_slice($member->skills_list, 0, 4) as $skill)
                                        <span class="badge text-bg-light border">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="d-flex justify-content-center gap-2 mt-auto">
                                @if ($member->email)<a href="mailto:{{ $member->email }}" class="social-link" style="border-color:#e2e8f0;color:#475569" aria-label="Email {{ $member->name }}"><i class="bi bi-envelope"></i></a>@endif
                                @if ($member->linkedin)<a href="{{ $member->linkedin }}" target="_blank" rel="noopener" class="social-link" style="border-color:#e2e8f0;color:#475569" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                                @if ($member->github)<a href="{{ $member->github }}" target="_blank" rel="noopener" class="social-link" style="border-color:#e2e8f0;color:#475569" aria-label="GitHub"><i class="bi bi-github"></i></a>@endif
                                @if ($member->twitter)<a href="{{ $member->twitter }}" target="_blank" rel="noopener" class="social-link" style="border-color:#e2e8f0;color:#475569" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>@endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-people"></i></div>
                        <h2 class="fs-5">Team profiles coming soon</h2>
                        <p class="text-muted">Please check back shortly.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $team->links() }}</div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container text-center">
            <span class="eyebrow">Join the team</span>
            <h2 class="section-title">We are always happy to meet good people.</h2>
            <p class="section-lead mb-4">If you care about craft and collaboration, send us a note.</p>
            <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Introduce yourself</a>
        </div>
    </section>
@endsection
