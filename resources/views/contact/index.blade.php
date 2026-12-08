@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact GlobalSpaceInfotech about your next web, mobile or software project. We reply within one business day.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            <h1>Let’s talk about your project.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                Share a little about what you are planning and we will get back to you within one business day.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 mb-4">
                @foreach ([
                    ['bi-envelope', 'Email us', 'hello@globalspaceinfotech.com', 'mailto:hello@globalspaceinfotech.com'],
                    ['bi-telephone', 'Call us', '+977 1 555 0199', 'tel:+97715550199'],
                    ['bi-geo-alt', 'Visit us', 'Jhamsikhel, Lalitpur, Nepal', null],
                    ['bi-clock', 'Office hours', 'Sun – Fri · 9:00 – 18:00', null],
                ] as [$icon, $label, $value, $link])
                    <div class="col-sm-6 col-lg-3">
                        <div class="card-lift h-100 p-4">
                            <div class="icon-badge mb-3"><i class="bi {{ $icon }}"></i></div>
                            <div class="small text-muted">{{ $label }}</div>
                            @if ($link)
                                <a href="{{ $link }}" class="fw-semibold">{{ $value }}</a>
                            @else
                                <div class="fw-semibold">{{ $value }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="admin-card p-4 p-md-5">
                        <h2 class="h5 mb-1">Send us a message</h2>
                        <p class="small text-muted mb-4">Fields marked with <span class="text-danger">*</span> are required.</p>

                        <form action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Full name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                           class="form-control @error('name') is-invalid @enderror" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Phone number</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                           class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="subject">Subject <span class="text-danger">*</span></label>
                                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                           class="form-control @error('subject') is-invalid @enderror" required>
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Message <span class="text-danger">*</span></label>
                                    <textarea id="message" name="message" rows="6"
                                              class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary btn-lg">Send message <i class="bi bi-send ms-1"></i></button>
                                    <span class="small text-muted">We never share your details.</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="admin-card p-4 mb-4">
                        <h2 class="h6 mb-3">What happens next?</h2>
                        <div class="d-grid gap-3">
                            @foreach ([
                                'We read your message and reply within one business day.',
                                'We schedule a short call to understand your goals.',
                                'We send a clear proposal with scope, timeline and cost.',
                            ] as $index => $step)
                                <div class="d-flex gap-3">
                                    <span class="icon-badge flex-shrink-0" style="width:34px;height:34px;font-size:.85rem">{{ $index + 1 }}</span>
                                    <span class="small text-muted pt-1">{{ $step }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-lift p-4">
                        <h2 class="h6 mb-2">Prefer to leave feedback?</h2>
                        <p class="small text-muted">Tell us about your experience working with us.</p>
                        <a href="{{ route('feedback.index') }}" class="btn btn-outline-primary w-100">Leave feedback</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
