@extends('layouts.admin')

@section('title', $member->exists ? 'Edit Team Member' : 'Add Team Member')

@section('content')
    @php $editing = $member->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.team.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to team</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit team member' : 'Add team member' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Full name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="position">Position <span class="text-danger">*</span></label>
                            <input type="text" id="position" name="position" value="{{ old('position', $member->position) }}" class="form-control @error('position') is-invalid @enderror" required>
                            @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="skills">Skills</label>
                            <input type="text" id="skills" name="skills" value="{{ old('skills', $member->skills) }}" class="form-control @error('skills') is-invalid @enderror" placeholder="Laravel, PHP, Figma">
                            @error('skills')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label" for="biography">Biography</label>
                        <textarea id="biography" name="biography" rows="6" class="form-control @error('biography') is-invalid @enderror">{{ old('biography', $member->biography) }}</textarea>
                        @error('biography')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label" for="linkedin">LinkedIn URL</label>
                            <input type="url" id="linkedin" name="linkedin" value="{{ old('linkedin', $member->linkedin) }}" class="form-control @error('linkedin') is-invalid @enderror" placeholder="https://linkedin.com/in/…">
                            @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="github">GitHub URL</label>
                            <input type="url" id="github" name="github" value="{{ old('github', $member->github) }}" class="form-control @error('github') is-invalid @enderror" placeholder="https://github.com/…">
                            @error('github')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="facebook">Facebook URL</label>
                            <input type="url" id="facebook" name="facebook" value="{{ old('facebook', $member->facebook) }}" class="form-control @error('facebook') is-invalid @enderror">
                            @error('facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="twitter">Twitter URL</label>
                            <input type="url" id="twitter" name="twitter" value="{{ old('twitter', $member->twitter) }}" class="form-control @error('twitter') is-invalid @enderror">
                            @error('twitter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="photo">Photo</label>
                        <input type="file" id="photo" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror" data-image-input="#member-photo">
                        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 2MB.</div>
                    </div>
                    <img id="member-photo" src="{{ $member->photo_url }}" alt="Member photo preview" class="thumb-lg w-100 mb-3 rounded-circle" style="aspect-ratio:1;max-width:220px;object-fit:cover">

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked(old('status', $editing ? $member->status : true))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create member' }}</button>
                        <a href="{{ route('admin.team.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
