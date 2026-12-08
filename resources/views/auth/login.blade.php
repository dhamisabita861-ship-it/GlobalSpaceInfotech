@extends('layouts.app')

@section('title', 'Login')
@section('meta_description', 'Sign in to your GlobalSpaceInfotech account.')

@section('content')
    <section class="section bg-soft" style="min-height:70vh">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    <div class="admin-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="icon-badge mx-auto mb-3"><i class="bi bi-shield-lock"></i></div>
                            <h1 class="h4 mb-1">Welcome back</h1>
                            <p class="small text-muted mb-0">Sign in to manage your profile.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger small">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="email">Email address</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg">Sign in</button>
                        </form>

                        <p class="small text-center text-muted mt-4 mb-0">
                            New here? <a href="{{ route('register') }}" class="fw-semibold">Create an account</a>
                        </p>
                    </div>

                    <div class="text-center small text-muted mt-3">
                        Demo admin: <strong>admin@globalspaceinfotech.com</strong> / <strong>password</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
