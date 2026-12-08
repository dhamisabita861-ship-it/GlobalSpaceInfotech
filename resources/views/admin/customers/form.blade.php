@extends('layouts.admin')

@section('title', $customer->exists ? 'Edit Customer' : 'Add Customer')

@section('content')
    @php $editing = $customer->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.customers.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to customers</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit customer' : 'Add customer' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.customers.update', $customer) : route('admin.customers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="company_name">Company name <span class="text-danger">*</span></label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $customer->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="contact_person">Contact person</label>
                            <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person', $customer->contact_person) }}" class="form-control @error('contact_person') is-invalid @enderror">
                            @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="website">Website</label>
                            <input type="url" id="website" name="website" value="{{ old('website', $customer->website) }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://…">
                            @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" rows="7" class="form-control @error('description') is-invalid @enderror">{{ old('description', $customer->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="logo">Logo</label>
                        <input type="file" id="logo" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror" data-image-input="#customer-logo">
                        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 2MB.</div>
                    </div>
                    <img id="customer-logo" src="{{ $customer->logo_url }}" alt="Customer logo preview" class="thumb-lg w-100 mb-3" style="object-fit:contain;background:#fff">

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked(old('status', $editing ? $customer->status : true))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create customer' }}</button>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
