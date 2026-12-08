@extends('layouts.app')

@section('title', 'Create Account')
@section('meta_description', 'Create a GlobalSpaceInfotech account to manage your profile and feedback.')

@section('content')
    <section class="section bg-soft" style="min-height:70vh">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="admin-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="icon-badge mx-auto mb-3"><i class="bi bi-person-plus"></i></div>
                            <h1 class="h4 mb-1">Create your account</h1>
                            <p class="small text-muted mb-0">Join the GlobalSpaceInfotech community.</p>
                        </div>

                        <form action="{{ route('register.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="name">Full name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="email">Email address</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">At least 8 characters.</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">Confirm password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg">Create account</button>
                        </form>

                        <p class="small text-center text-muted mt-4 mb-0">
                            Already registered? <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
