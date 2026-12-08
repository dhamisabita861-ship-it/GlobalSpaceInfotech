@extends('layouts.app')

@section('title', 'My Profile')
@section('meta_description', 'Manage your GlobalSpaceInfotech profile and password.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
            <h1>My profile</h1>
            <p class="text-muted mb-0">Manage your personal details and account security.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="admin-card p-4 text-center">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle mb-3" style="width:110px;height:110px;object-fit:cover">
                        <h2 class="h5 mb-1">{{ $user->name }}</h2>
                        <p class="small text-muted mb-2">{{ $user->email }}</p>
                        <span class="chip {{ $user->is_admin ? '' : 'success' }}">{{ $user->is_admin ? 'Administrator' : 'Member' }}</span>

                        <hr class="my-4">

                        <div class="text-start small">
                            @if ($user->phone)<div class="mb-2"><i class="bi bi-telephone me-2 text-muted"></i>{{ $user->phone }}</div>@endif
                            <div class="mb-2"><i class="bi bi-calendar3 me-2 text-muted"></i>Joined {{ $user->created_at->format('M Y') }}</div>
                            @if ($user->is_admin)
                                <div class="mb-0"><i class="bi bi-speedometer2 me-2 text-muted"></i><a href="{{ route('admin.dashboard') }}">Open admin dashboard</a></div>
                            @endif
                        </div>

                        @if ($user->bio)
                            <p class="small text-muted mt-3 mb-0 text-start">{{ $user->bio }}</p>
                        @endif
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="admin-card p-4 mb-4">
                        <h2 class="h5 mb-1">Profile details</h2>
                        <p class="small text-muted mb-4">Update your name, contact information and avatar.</p>

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Full name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                           class="form-control @error('name') is-invalid @enderror" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                           class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Phone</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                           class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="avatar">Profile photo</label>
                                    <input type="file" id="avatar" name="avatar" accept="image/*"
                                           class="form-control @error('avatar') is-invalid @enderror"
                                           data-image-input="#avatar-preview">
                                    @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="Avatar preview" class="rounded-circle mt-2" style="width:56px;height:56px;object-fit:cover">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="bio">Short bio</label>
                                    <textarea id="bio" name="bio" rows="4"
                                              class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
                                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="admin-card p-4">
                        <h2 class="h5 mb-1">Change password</h2>
                        <p class="small text-muted mb-4">Use a strong password you do not reuse elsewhere.</p>

                        <form action="{{ route('profile.password') }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="current_password">Current password</label>
                                    <input type="password" id="current_password" name="current_password"
                                           class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="new_password">New password</label>
                                    <input type="password" id="new_password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="password_confirmation">Confirm new password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="form-control" required autocomplete="new-password">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-outline-primary">Update password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
