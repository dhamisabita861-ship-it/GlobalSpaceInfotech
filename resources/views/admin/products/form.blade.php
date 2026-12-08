@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
    @php $editing = $product->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.products.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to products</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit product' : 'Add product' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="name">Product name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required data-slug-source>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="auto-generated from name" data-slug-target>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="short_description">Short description</label>
                        <textarea id="short_description" name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $product->short_description) }}</textarea>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="full_description">Full description</label>
                        <textarea id="full_description" name="full_description" rows="8" class="form-control @error('full_description') is-invalid @enderror">{{ old('full_description', $product->full_description) }}</textarea>
                        @error('full_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="features">Features</label>
                        <textarea id="features" name="features" rows="5" class="form-control @error('features') is-invalid @enderror" placeholder="One feature per line">{{ old('features', $product->features) }}</textarea>
                        <div class="form-text">Enter one feature per line.</div>
                        @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4 mb-4">
                    <div class="mb-3">
                        <label class="form-label" for="price">Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price ?? 0) }}" class="form-control @error('price') is-invalid @enderror" required>
                        </div>
                        @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="image">Image</label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" data-image-input="#product-image">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 2MB.</div>
                    </div>
                    <img id="product-image" src="{{ $product->image_url }}" alt="Product image preview" class="thumb-lg w-100">
                </div>

                <div class="admin-card p-4">
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked(old('status', $editing ? $product->status : true))>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create product' }}</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
