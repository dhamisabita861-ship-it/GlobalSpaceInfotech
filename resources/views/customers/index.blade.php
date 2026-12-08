@extends('layouts.app')

@section('title', 'Customers & Clients')
@section('meta_description', 'Meet the organisations that trust GlobalSpaceInfotech with their websites, applications and digital transformation projects.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Customers</li>
                </ol>
            </nav>
            <h1>Partners who trust our work.</h1>
            <p class="text-muted mb-0" style="max-width:640px">
                We are grateful to work alongside organisations that value quality, clarity and long-term thinking.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                @forelse ($customers as $customer)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-lift h-100 p-4 d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ $customer->logo_url }}" alt="{{ $customer->company_name }} logo" class="rounded border" style="width:74px;height:58px;object-fit:contain;background:#fff;padding:.35rem">
                                <div>
                                    <h2 class="fs-6 mb-1">{{ $customer->company_name }}</h2>
                                    <span class="small text-muted">{{ $customer->projects_count }} {{ Str::plural('project', $customer->projects_count) }}</span>
                                </div>
                            </div>

                            <p class="small text-muted flex-grow-1">{{ $customer->description }}</p>

                            <div class="small mt-3">
                                @if ($customer->contact_person)
                                    <div class="mb-1"><i class="bi bi-person me-2 text-muted"></i>{{ $customer->contact_person }}</div>
                                @endif
                                @if ($customer->website)
                                    <a href="{{ $customer->website }}" target="_blank" rel="noopener" class="fw-semibold">
                                        <i class="bi bi-globe me-2"></i>{{ parse_url($customer->website, PHP_URL_HOST) ?? $customer->website }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-badge mx-auto mb-3"><i class="bi bi-buildings"></i></div>
                        <h2 class="fs-5">No customers to show yet</h2>
                        <p class="text-muted">Please check back soon.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container text-center">
            <span class="eyebrow">Join them</span>
            <h2 class="section-title">Become our next success story.</h2>
            <p class="section-lead mb-4">We would love to learn about your organisation and its goals.</p>
            <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Contact us</a>
        </div>
    </section>
@endsection
