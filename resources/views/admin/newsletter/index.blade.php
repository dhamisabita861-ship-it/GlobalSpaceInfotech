@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Newsletter Subscribers</h1>
            <p class="text-muted small mb-0">Manage the email list collected from the website.</p>
        </div>
        <span class="badge text-bg-light border">{{ $subscribers->total() }} total</span>
    </div>

    <form action="{{ route('admin.newsletter.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search by email…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.newsletter.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Email</th><th>Status</th><th>Subscribed</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($subscribers as $subscriber)
                        <tr>
                            <td class="fw-semibold">{{ $subscriber->email }}</td>
                            <td>
                                <span class="badge text-bg-{{ $subscriber->status ? 'success' : 'secondary' }}">
                                    {{ $subscriber->status ? 'Subscribed' : 'Unsubscribed' }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $subscriber->created_at->format('M j, Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <form action="{{ route('admin.newsletter.toggle', $subscriber) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-light" title="{{ $subscriber->status ? 'Unsubscribe' : 'Resubscribe' }}">
                                            <i class="bi {{ $subscriber->status ? 'bi-toggle-on text-success' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.newsletter.show', $subscriber) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <form action="{{ route('admin.newsletter.destroy', $subscriber) }}" method="POST" onsubmit="return confirm('Remove this subscriber?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No subscribers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $subscribers->links() }}</div>
@endsection
