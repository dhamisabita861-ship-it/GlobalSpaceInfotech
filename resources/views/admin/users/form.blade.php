@extends('layouts.admin')

@section('title', $user->exists ? 'Edit User' : 'Add User')

@section('content')
    @php $editing = $user->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to users</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit user' : 'Add user' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Full name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password {{ $editing ? '' : '*' }}</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" @if (! $editing) required @endif autocomplete="new-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">{{ $editing ? 'Leave blank to keep the current password.' : 'At least 8 characters.' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="bio">Bio</label>
                            <textarea id="bio" name="bio" rows="4" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="avatar">Avatar</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control @error('avatar') is-invalid @enderror" data-image-input="#user-avatar">
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 1MB.</div>
                    </div>
                    <img id="user-avatar" src="{{ $user->avatar_url }}" alt="Avatar preview" class="rounded-circle mb-3 d-block mx-auto" style="width:120px;height:120px;object-fit:cover">

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="is_admin" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_admin" name="is_admin" value="1" @checked(old('is_admin', $editing ? $user->is_admin : false)) @disabled($editing && $user->id === auth()->id())>
                        <label class="form-check-label" for="is_admin">Administrator</label>
                    </div>
                    @if ($editing && $user->id === auth()->id())
                        <div class="small text-muted mb-3">You cannot remove your own administrator access.</div>
                    @endif

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create user' }}</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
