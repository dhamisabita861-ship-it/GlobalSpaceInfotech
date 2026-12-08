@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Blog Post' : 'New Blog Post')

@section('content')
    @php $editing = $post->exists; @endphp

    <div class="mb-4">
        <a href="{{ route('admin.blog-posts.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to posts</a>
        <h1 class="h4 mt-2 mb-0">{{ $editing ? 'Edit post' : 'New post' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong class="d-block mb-1">Please fix the following:</strong>
            <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="form-control @error('title') is-invalid @enderror" required data-slug-source>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="auto-generated from title" data-slug-target>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="excerpt">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="content">Content</label>
                        <textarea id="content" name="content" rows="14" class="form-control @error('content') is-invalid @enderror">{{ old('content', $post->content) }}</textarea>
                        <div class="form-text">Plain text with line breaks is supported.</div>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card p-4 mb-4">
                    <div class="mb-3">
                        <label class="form-label" for="blog_category_id">Category</label>
                        <select id="blog_category_id" name="blog_category_id" class="form-select @error('blog_category_id') is-invalid @enderror">
                            <option value="">— No category —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('blog_category_id', $post->blog_category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('blog_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="author">Author</label>
                        <input type="text" id="author" name="author" value="{{ old('author', $post->author) }}" class="form-control @error('author') is-invalid @enderror">
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="published_at">Published at</label>
                        <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('published_at') is-invalid @enderror">
                        <div class="form-text">Leave blank to publish now.</div>
                        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="admin-card p-4">
                    <div class="mb-3">
                        <label class="form-label" for="featured_image">Featured image</label>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*" class="form-control @error('featured_image') is-invalid @enderror" data-image-input="#post-image">
                        @error('featured_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · max 2MB.</div>
                    </div>
                    <img id="post-image" src="{{ $post->featured_image_url }}" alt="Post image preview" class="thumb-lg w-100 mb-3">

                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked(old('status', $editing ? $post->status : true))>
                        <label class="form-check-label" for="status">Published</label>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create post' }}</button>
                        <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
