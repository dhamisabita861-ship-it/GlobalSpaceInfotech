@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'Add Project')

@section('content')
    @php $editing = $project->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.projects.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to projects</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit project' : 'Add project' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="name">Project name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}" class="form-control @error('name') is-invalid @enderror" required data-slug-source>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $project->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="auto-generated from name" data-slug-target>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" rows="9" class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="technologies">Technologies</label>
                        <input type="text" id="technologies" name="technologies" value="{{ old('technologies', $project->technologies) }}" class="form-control @error('technologies') is-invalid @enderror" placeholder="Laravel, Vue.js, MySQL">
                        <div class="form-text">Separate technologies with commas.</div>
                        @error('technologies')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4 mb-4">
                    <div class="mb-3">
                        <label class="form-label" for="category">Category</label>
                        <input type="text" id="category" name="category" value="{{ old('category', $project->category) }}" class="form-control @error('category') is-invalid @enderror" placeholder="Web Application">
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="customer_id">Client</label>
                        <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                            <option value="">— No client —</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id', $project->customer_id) == $customer->id)>{{ $customer->company_name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="completion_date">Completion date</label>
                        <input type="date" id="completion_date" name="completion_date" value="{{ old('completion_date', optional($project->completion_date)->format('Y-m-d')) }}" class="form-control @error('completion_date') is-invalid @enderror">
                        @error('completion_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="project_url">Project URL</label>
                        <input type="url" id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}" class="form-control @error('project_url') is-invalid @enderror" placeholder="https://…">
                        @error('project_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="image">Image</label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" data-image-input="#project-image">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 2MB.</div>
                    </div>
                    <img id="project-image" src="{{ $project->image_url }}" alt="Project image preview" class="thumb-lg w-100 mb-3">

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked(old('status', $editing ? $project->status : true))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create project' }}</button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
