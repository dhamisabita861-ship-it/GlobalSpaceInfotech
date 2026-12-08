@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Customers</h1>
            <p class="text-muted small mb-0">Manage client organisations and their contact details.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add customer</a>
    </div>

    <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search customers…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.customers.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Company</th><th>Contact</th><th>Projects</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $customer->logo_url }}" alt="{{ $customer->company_name }}" class="thumb" style="object-fit:contain;background:#fff">
                                    <div>
                                        <div class="fw-semibold">{{ $customer->company_name }}</div>
                                        @if ($customer->website)
                                            <div class="small text-muted">{{ parse_url($customer->website, PHP_URL_HOST) }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $customer->contact_person ?: '—' }}</td>
                            <td><span class="badge text-bg-light border">{{ $customer->projects_count }}</span></td>
                            <td><span class="badge text-bg-{{ $customer->status ? 'success' : 'secondary' }}">{{ $customer->status ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Delete this customer? Their projects will remain without a client.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $customers->links() }}</div>
@endsection
