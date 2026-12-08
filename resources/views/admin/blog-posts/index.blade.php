@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Blog Posts</h1>
            <p class="text-muted small mb-0">Write and manage articles for the public blog.</p>
        </div>
        <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New post</a>
    </div>

    <form action="{{ route('admin.blog-posts.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search posts…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.blog-posts.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Post</th><th>Category</th><th>Author</th><th>Published</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="thumb">
                                    <div class="fw-semibold" style="max-width:280px">{{ Str::limit($post->title, 48) }}</div>
                                </div>
                            </td>
                            <td class="small">{{ optional($post->category)->name ?? '—' }}</td>
                            <td class="small">{{ $post->author ?: '—' }}</td>
                            <td class="small text-muted">{{ optional($post->published_at)->format('M j, Y') ?? '—' }}</td>
                            <td><span class="badge text-bg-{{ $post->status ? 'success' : 'secondary' }}">{{ $post->status ? 'Published' : 'Draft' }}</span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.blog-posts.show', $post) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.blog-posts.edit', $post) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.blog-posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No posts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $posts->links() }}</div>
@endsection
