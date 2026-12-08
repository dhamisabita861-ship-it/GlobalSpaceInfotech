@extends('layouts.app')

@section('title', 'Feedback')
@section('meta_description', 'Read what clients say about GlobalSpaceInfotech and share your own feedback.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Feedback</li>
                </ol>
            </nav>
            <h1>Your experience matters to us.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                Read honest feedback from clients and partners, or share your own experience.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3 mb-4 p-4 admin-card">
                        <div class="display-5 fw-bold text-primary">{{ number_format((float) ($averageRating ?? 0), 1) }}</div>
                        <div>
                            <div class="stars mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($averageRating ?? 0) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <div class="small text-muted">Average rating from {{ $feedback->total() }} approved {{ Str::plural('review', $feedback->total()) }}</div>
                        </div>
                    </div>

                    <div class="row g-4">
                        @forelse ($feedback as $item)
                            <div class="col-md-6">
                                <div class="quote-card h-100">
                                    <div class="stars mb-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="small">“{{ $item->message }}”</p>
                                    <div class="d-flex align-items-center gap-2 mt-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=eef2ff&color=4f46e5" alt="{{ $item->name }}" class="avatar" style="width:34px;height:34px">
                                        <div>
                                            <div class="fw-semibold small">{{ $item->name }}</div>
                                            <div class="text-muted" style="font-size:.75rem">{{ $item->created_at->format('M j, Y') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <div class="icon-badge mx-auto mb-3"><i class="bi bi-chat-square-heart"></i></div>
                                <h2 class="fs-5">No approved feedback yet</h2>
                                <p class="text-muted">Be the first to share your experience.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">{{ $feedback->links() }}</div>
                </div>

                <aside class="col-lg-4">
                    <div class="admin-card p-4" style="position:sticky;top:96px">
                        <h2 class="h5 mb-1">Share your feedback</h2>
                        <p class="small text-muted">Your review appears publicly after moderation.</p>

                        <form action="{{ route('feedback.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="fb-name">Your name <span class="text-danger">*</span></label>
                                <input type="text" id="fb-name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="fb-email">Email address <span class="text-danger">*</span></label>
                                <input type="email" id="fb-email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating <span class="text-danger">*</span></label>
                                <div class="rating-input">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" @checked(old('rating', 5) == $i)>
                                        <label for="rating-{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}"><i class="bi bi-star-fill"></i></label>
                                    @endfor
                                </div>
                                @error('rating')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="fb-message">Your feedback <span class="text-danger">*</span></label>
                                <textarea id="fb-message" name="message" rows="5"
                                          class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Submit feedback</button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
