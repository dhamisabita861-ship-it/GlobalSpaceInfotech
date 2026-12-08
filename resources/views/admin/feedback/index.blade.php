@extends('layouts.admin')

@section('title', 'Feedback')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Feedback</h1>
            <p class="text-muted small mb-0">Approve, reject and manage client feedback.</p>
        </div>
    </div>

    <form action="{{ route('admin.feedback.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search feedback…">
        </div>
        <div class="col-sm-3 col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if ($search || $status)<a href="{{ route('admin.feedback.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>From</th><th>Rating</th><th>Message</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($feedback as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->name }}</div>
                                <div class="small text-muted">{{ $item->email }}</div>
                            </td>
                            <td class="stars" style="font-size:.76rem">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </td>
                            <td class="small" style="max-width:320px">{{ Str::limit($item->message, 80) }}</td>
                            <td>
                                <span class="badge text-bg-{{ $item->status === 'approved' ? 'success' : ($item->status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.feedback.show', $item) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <form action="{{ route('admin.feedback.status', $item) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="btn btn-sm btn-light text-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="{{ route('admin.feedback.status', $item) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-sm btn-light text-warning" title="Reject"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                    <form action="{{ route('admin.feedback.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this feedback?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No feedback found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $feedback->links() }}</div>
@endsection
