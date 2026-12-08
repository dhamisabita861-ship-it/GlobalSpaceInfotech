@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Contact Messages</h1>
            <p class="text-muted small mb-0">Read and manage enquiries submitted through the contact form.</p>
        </div>
    </div>

    <form action="{{ route('admin.messages.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search messages…">
        </div>
        <div class="col-sm-3 col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if ($search || $status)<a href="{{ route('admin.messages.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>From</th><th>Subject</th><th>Status</th><th>Received</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr class="{{ $message->status === 'new' ? 'fw-semibold' : '' }}">
                            <td>
                                <div>{{ $message->name }}</div>
                                <div class="small text-muted fw-normal">{{ $message->email }}</div>
                            </td>
                            <td>{{ Str::limit($message->subject, 45) }}</td>
                            <td>
                                <span class="badge text-bg-{{ $message->status === 'new' ? 'danger' : ($message->status === 'replied' ? 'success' : ($message->status === 'archived' ? 'secondary' : 'info')) }}">
                                    {{ ucfirst($message->status) }}
                                </span>
                            </td>
                            <td class="small text-muted fw-normal">{{ $message->created_at->format('M j, Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-light" title="Open"><i class="bi bi-eye"></i></a>
                                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No messages found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $messages->links() }}</div>
@endsection
