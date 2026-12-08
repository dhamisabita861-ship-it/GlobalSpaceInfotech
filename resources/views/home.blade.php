@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'GlobalSpaceInfotech builds web applications, mobile apps, cloud platforms and digital experiences for ambitious organisations in Nepal and beyond.')

@section('content')
    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow"><i class="bi bi-stars"></i> GlobalSpaceInfotech · Kathmandu</span>
                    <h1 class="mt-3">We design and engineer the digital systems that move your business forward.</h1>
                    <p class="lead mt-3">
                        From idea to launch, we partner with growing organisations to design and build
                        web, mobile and cloud products that people love to use.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-4 hero-actions">
                        <a href="{{ route('services.index') }}" class="btn btn-primary btn-lg">Explore services <i class="bi bi-arrow-right ms-1"></i></a>
                        <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg">Start a project</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-4 pt-2">
                        <div>
                            <strong class="fs-4 d-block">{{ $stats['projects'] }}+</strong>
                            <span class="small text-muted">Projects delivered</span>
                        </div>
                        <div>
                            <strong class="fs-4 d-block">{{ $stats['clients'] }}+</strong>
                            <span class="small text-muted">Happy clients</span>
                        </div>
                        <div>
                            <strong class="fs-4 d-block">{{ $stats['services'] }}</strong>
                            <span class="small text-muted">Expert services</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-panel">
                        <div class="hero-panel-top">
                            <span class="hero-dot" style="background:#f87171"></span>
                            <span class="hero-dot" style="background:#fbbf24"></span>
                            <span class="hero-dot" style="background:#34d399"></span>
                            <span class="ms-auto small text-muted">globalspaceinfotech.com</span>
                        </div>
                        <div class="hero-panel-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="small text-muted">Product delivery</div>
                                    <div class="fw-bold fs-5">Sprint overview</div>
                                </div>
                                <span class="chip success">On track</span>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-4"><div class="mini-stat"><span>Velocity</span><strong>42</strong></div></div>
                                <div class="col-4"><div class="mini-stat"><span>Quality</span><strong>98%</strong></div></div>
                                <div class="col-4"><div class="mini-stat"><span>Uptime</span><strong>99.9</strong></div></div>
                            </div>
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between small mb-2"><span>Discovery &amp; strategy</span><span class="text-muted">100%</span></div>
                                <div class="progress mb-3" style="height:6px"><div class="progress-bar" style="width:100%;background:var(--brand)"></div></div>
                                <div class="d-flex justify-content-between small mb-2"><span>Design &amp; prototyping</span><span class="text-muted">80%</span></div>
                                <div class="progress mb-3" style="height:6px"><div class="progress-bar" style="width:80%;background:var(--accent)"></div></div>
                                <div class="d-flex justify-content-between small mb-2"><span>Engineering &amp; QA</span><span class="text-muted">55%</span></div>
                                <div class="progress" style="height:6px"><div class="progress-bar" style="width:55%;background:#6366f1"></div></div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="chip">Laravel</span>
                                <span class="chip">Vue</span>
                                <span class="chip">AWS</span>
                                <span class="ms-auto small text-muted">Updated now</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Client logos -->
    <section class="section-sm">
        <div class="container">
            <p class="text-center text-muted small text-uppercase fw-bold mb-4" style="letter-spacing:.12em">Trusted by forward-thinking teams</p>
            <div class="row g-3 justify-content-center">
                @foreach ($customers->take(6) as $customer)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('customers.index') }}" class="client-logo" title="{{ $customer->company_name }}">
                            <img src="{{ $customer->logo_url }}" alt="{{ $customer->company_name }} logo" loading="lazy">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About preview -->
    <section class="section bg-soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://picsum.photos/seed/globalspace-about/1000/740" alt="GlobalSpaceInfotech team collaborating" class="media-cover" loading="lazy">
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow">Who we are</span>
                    <h2 class="section-title">A technology partner that cares about outcomes, not just output.</h2>
                    <p class="text-muted">
                        GlobalSpaceInfotech is a full-service software company helping organisations modernise
                        operations, launch digital products and create memorable customer experiences.
                        We combine business understanding with strong engineering discipline.
                    </p>
                    <div class="row g-3 mt-2">
                        <div class="col-sm-6">
                            <div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Senior engineers on every project</span></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Transparent, agile delivery</span></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Design-led user experiences</span></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary mt-1"></i><span class="small">Long-term support and care</span></div>
                        </div>
                    </div>
                    <a href="{{ route('about') }}" class="btn btn-primary mt-4">More about us <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow">What we do</span>
                <h2 class="section-title">Services built around your goals</h2>
                <p class="section-lead">Strategy, design, engineering and support — joined up in one accountable team.</p>
            </div>

            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('services.show', $service) }}" class="card-lift d-block h-100 text-reset">
                            <div class="card-body-lg">
                                <div class="icon-badge mb-3"><i class="bi {{ $service->icon ?: 'bi-gear' }}"></i></div>
                                <h3>{{ $service->title }}</h3>
                                <p>{{ Str::limit($service->short_description, 110) }}</p>
                                <span class="small fw-semibold text-primary mt-3 d-inline-block">Learn more <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="pb-5">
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

    <!-- Products -->
    <section class="section bg-soft">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Our products</span>
                    <h2 class="section-title mb-0">Ready-to-use software, built with care</h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">All products</a>
            </div>

            <div class="row g-4">
                @foreach ($products->take(3) as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-lift h-100">
                            <div class="card-media"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"></div>
                            <div class="card-body-lg">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h3 class="mb-1">{{ $product->name }}</h3>
                                    <span class="fw-bold text-primary">${{ number_format((float) $product->price, 0) }}</span>
                                </div>
                                <p>{{ Str::limit($product->short_description, 90) }}</p>
                                <a href="{{ route('products.show', $product) }}" class="small fw-semibold text-primary mt-3 d-inline-block">View product <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Projects -->
    <section class="section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Selected work</span>
                    <h2 class="section-title mb-0">Projects that moved the needle</h2>
                </div>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-primary">View portfolio</a>
            </div>

            <div class="row g-4">
                @foreach ($projects->take(3) as $project)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('projects.show', $project) }}" class="card-lift d-block h-100 text-reset">
                            <div class="card-media"><img src="{{ $project->image_url }}" alt="{{ $project->name }}" loading="lazy"></div>
                            <div class="card-body-lg">
                                <span class="chip mb-2">{{ $project->category ?: 'Project' }}</span>
                                <h3>{{ $project->name }}</h3>
                                <p>{{ Str::limit($project->description, 90) }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why choose us -->
    <section class="section bg-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow">Why GlobalSpaceInfotech</span>
                <h2 class="section-title">A partner you can rely on</h2>
                <p class="section-lead">We combine technical depth with clear communication and a genuine interest in your success.</p>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['bi-lightning-charge', 'Fast, focused delivery', 'Small senior teams, short feedback loops and a bias toward shipping useful increments.'],
                    ['bi-shield-check', 'Security by default', 'Validation, authorisation and secure coding practices are part of the definition of done.'],
                    ['bi-graph-up-arrow', 'Business-first thinking', 'We measure success by the outcomes your organisation sees, not lines of code.'],
                    ['bi-chat-square-text', 'Clear communication', 'Weekly demos, honest updates and documentation you can actually use.'],
                ] as [$icon, $title, $text])
                    <div class="col-md-6 col-lg-3">
                        <div class="card-lift p-4 h-100">
                            <div class="icon-badge mb-3"><i class="bi {{ $icon }}"></i></div>
                            <h3 class="fs-6">{{ $title }}</h3>
                            <p class="small text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="eyebrow">Testimonials</span>
                    <h2 class="section-title">What our clients say</h2>
                    <p class="section-lead">Real feedback from teams we have worked alongside.</p>
                </div>
                <div class="row g-4">
                    @foreach ($testimonials as $testimonial)
                        <div class="col-md-6 col-lg-4">
                            <div class="quote-card">
                                <div class="stars mb-3">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $testimonial->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </div>
                                <p>“{{ Str::limit($testimonial->message, 190) }}”</p>
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial->name) }}&background=eef2ff&color=4f46e5" alt="{{ $testimonial->name }}" class="avatar">
                                    <div>
                                        <div class="fw-semibold small">{{ $testimonial->name }}</div>
                                        <div class="text-muted small">Verified client</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Blog -->
    @if ($posts->isNotEmpty())
        <section class="section bg-soft">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div>
                        <span class="eyebrow">Insights</span>
                        <h2 class="section-title mb-0">Ideas from our team</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">Read the blog</a>
                </div>

                <div class="row g-4">
                    @foreach ($posts as $post)
                        <div class="col-md-6 col-lg-4">
                            <a href="{{ route('blog.show', $post) }}" class="card-lift d-block h-100 text-reset">
                                <div class="card-media"><img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy"></div>
                                <div class="card-body-lg">
                                    <div class="post-meta mb-2">
                                        <span class="chip">{{ $post->category->name ?? 'Article' }}</span>
                                        <span><i class="bi bi-calendar3 me-1"></i>{{ optional($post->published_at)->format('M j, Y') }}</span>
                                    </div>
                                    <h3>{{ Str::limit($post->title, 75) }}</h3>
                                    <p>{{ Str::limit($post->excerpt, 95) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA -->
    <section class="section">
        <div class="container">
            <div class="stat-band text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <span class="eyebrow" style="background:rgba(255,255,255,.12);color:#fff">Let’s build together</span>
                        <h2 class="mt-3 mb-2 text-white">Have a project in mind? Let’s talk.</h2>
                        <p class="mb-4" style="color:rgba(255,255,255,.72)">
                            Tell us about your goals and we will come back with a clear, practical plan.
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg">Contact us</a>
                            <a href="{{ route('feedback.index') }}" class="btn btn-outline-light btn-lg">Leave feedback</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
