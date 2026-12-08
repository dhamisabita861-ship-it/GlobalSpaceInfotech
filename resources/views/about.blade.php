@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about GlobalSpaceInfotech — our story, vision, mission, values and the team behind our software, web and mobile projects.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
            <h1>Technology built around your business.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                We are a team of strategists, designers and engineers who believe great software
                starts with understanding people and ends with measurable impact.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow">Our story</span>
                    <h2 class="section-title">Built to make technology feel simpler.</h2>
                    <p class="text-muted">
                        GlobalSpaceInfotech began with a simple observation: many organisations were being
                        sold technology that looked impressive but did not solve the real problem. We set
                        out to build a different kind of company — one that starts with listening, designs
                        with empathy and engineers for the long term.
                    </p>
                    <p class="text-muted">
                        Since then we have helped finance, hospitality, retail, logistics and healthcare
                        teams modernise their operations, launch new products and create better experiences
                        for their customers. We stay small enough to care and experienced enough to deliver.
                    </p>
                    <div class="row g-3 mt-3">
                        <div class="col-sm-6"><div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Founded in Kathmandu</span></div></div>
                        <div class="col-sm-6"><div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Global delivery experience</span></div></div>
                        <div class="col-sm-6"><div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Design and engineering in-house</span></div></div>
                        <div class="col-sm-6"><div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Long-term partnerships</span></div></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://picsum.photos/seed/globalspace-about-page/1000/760" alt="The GlobalSpaceInfotech team at work" class="media-cover" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card-lift h-100 p-4">
                        <div class="icon-badge mb-3"><i class="bi bi-eye"></i></div>
                        <h3>Our vision</h3>
                        <p class="text-muted mb-0">
                            To be the most trusted technology partner for organisations that want to grow
                            responsibly — known for thoughtful design, dependable engineering and genuine care.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-lift h-100 p-4">
                        <div class="icon-badge mb-3"><i class="bi bi-bullseye"></i></div>
                        <h3>Our mission</h3>
                        <p class="text-muted mb-0">
                            To help teams turn complex problems into simple, useful digital products through
                            clear thinking, strong craft and honest collaboration.
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5 mb-4">
                <span class="eyebrow">Core values</span>
                <h2 class="section-title">The principles behind our work</h2>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['bi-heart', 'Care', 'We treat every project and every relationship as if it were our own.'],
                    ['bi-brightness-high', 'Clarity', 'We communicate plainly, share context early and avoid jargon.'],
                    ['bi-tools', 'Craft', 'We sweat the details because quality is felt in the small things.'],
                    ['bi-arrow-repeat', 'Improvement', 'We reflect, measure and keep getting better together.'],
                ] as [$icon, $title, $text])
                    <div class="col-sm-6 col-lg-3">
                        <div class="card-lift h-100 p-4">
                            <div class="icon-badge mb-3"><i class="bi {{ $icon }}"></i></div>
                            <h3 class="fs-6">{{ $title }}</h3>
                            <p class="small text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="stat-band">
                <div class="row g-3">
                    <div class="col-6 col-lg-3"><div class="stat"><strong>{{ $stats['projects'] }}+</strong><span>Projects delivered</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat"><strong>{{ $stats['clients'] }}+</strong><span>Client partnerships</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat"><strong>{{ $stats['services'] }}</strong><span>Service offerings</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat"><strong>{{ $stats['team'] }}</strong><span>Specialists in-house</span></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow">Why choose us</span>
                <h2 class="section-title">What working with GlobalSpaceInfotech feels like</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['bi-people', 'A real team, not a hand-off', 'The people you meet at the start are the people who do the work.'],
                    ['bi-clipboard-check', 'Plans you can follow', 'Clear scope, milestones and a shared view of progress at every step.'],
                    ['bi-lock', 'Security and quality', 'Testing, validation and secure defaults are built into our process.'],
                    ['bi-headset', 'Support after launch', 'We stay available for improvements, training and maintenance.'],
                ] as [$icon, $title, $text])
                    <div class="col-md-6">
                        <div class="card-lift h-100 p-4 d-flex gap-3">
                            <div class="icon-badge flex-shrink-0"><i class="bi {{ $icon }}"></i></div>
                            <div>
                                <h3 class="fs-6 mb-1">{{ $title }}</h3>
                                <p class="small text-muted mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Our people</span>
                    <h2 class="section-title mb-0">Meet the team</h2>
                </div>
                <a href="{{ route('team.index') }}" class="btn btn-outline-primary">Full team</a>
            </div>
            <div class="row g-4">
                @foreach ($team->take(3) as $member)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-lift h-100 text-center p-4">
                            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="rounded-circle mx-auto mb-3" style="width:112px;height:112px;object-fit:cover">
                            <h3 class="fs-6 mb-1">{{ $member->name }}</h3>
                            <p class="small text-muted mb-2">{{ $member->position }}</p>
                            <a href="{{ route('team.index') }}" class="small fw-semibold text-primary">View profile <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="eyebrow">Work with us</span>
                    <h2 class="section-title">Ready to start something meaningful?</h2>
                    <p class="section-lead mb-4">We would love to hear about your goals, challenges and ideas.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Get in touch</a>
                </div>
            </div>
        </div>
    </section>
@endsection
