@extends('layouts.admin')

@section('title', 'Blog Categories')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Blog Categories</h1>
            <p class="text-muted small mb-0">Organise blog posts into clear topic groups.</p>
        </div>
        <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add category</a>
    </div>

    <form action="{{ route('admin.blog-categories.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search categories…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.blog-categories.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Name</th><th>Slug</th><th>Posts</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="small text-muted">{{ $category->slug }}</td>
                            <td><span class="badge text-bg-light border">{{ $category->posts_count }}</span></td>
                            <td><span class="badge text-bg-{{ $category->status ? 'success' : 'secondary' }}">{{ $category->status ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.blog-categories.show', $category) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.blog-categories.edit', $category) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.blog-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category? Posts will become uncategorised.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $categories->links() }}</div>
@endsection
