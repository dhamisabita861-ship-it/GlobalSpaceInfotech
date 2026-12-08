@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Products</h1>
            <p class="text-muted small mb-0">Manage your software product catalogue.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add product</a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search products…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.products.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Product</th><th>Price</th><th>Status</th><th>Updated</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb">
                                    <div>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <div class="small text-muted">{{ Str::limit($product->short_description, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-semibold">${{ number_format((float) $product->price, 2) }}</td>
                            <td><span class="badge text-bg-{{ $product->status ? 'success' : 'secondary' }}">{{ $product->status ? 'Active' : 'Inactive' }}</span></td>
                            <td class="small text-muted">{{ $product->updated_at->format('M j, Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $products->links() }}</div>
@endsection
