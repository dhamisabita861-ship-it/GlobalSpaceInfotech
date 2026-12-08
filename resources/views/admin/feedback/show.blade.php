@extends('layouts.admin')

@section('title', 'Feedback Details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.feedback.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to feedback</a>
            <h1 class="h4 mt-2 mb-0">Feedback from {{ $feedback->name }}</h1>
        </div>
        <form action="{{ route('admin.feedback.destroy', $feedback) }}" method="POST" onsubmit="return confirm('Delete this feedback?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Message</span>
                    <span class="badge text-bg-{{ $feedback->status === 'approved' ? 'success' : ($feedback->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($feedback->status) }}</span>
                </div>
                <div class="card-body">
                    <div class="stars mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                        <span class="text-muted small ms-2">{{ $feedback->rating }} / 5</span>
                    </div>
                    <div class="prose" style="font-size:.95rem">
                        {!! nl2br(e($feedback->message)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="card-header">Sender</div>
                <div class="card-body small">
                    <div class="mb-2"><span class="text-muted">Name:</span> <strong>{{ $feedback->name }}</strong></div>
                    <div class="mb-2"><span class="text-muted">Email:</span> <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a></div>
                    <div class="mb-0"><span class="text-muted">Submitted:</span> {{ $feedback->created_at->format('M j, Y H:i') }}</div>
                </div>
            </div>

            <div class="admin-card">
                <div class="card-header">Moderation</div>
                <div class="card-body d-grid gap-2">
                    <form action="{{ route('admin.feedback.status', $feedback) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button class="btn btn-success w-100" type="submit"><i class="bi bi-check-lg me-1"></i>Approve</button>
                    </form>
                    <form action="{{ route('admin.feedback.status', $feedback) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button class="btn btn-outline-warning w-100" type="submit"><i class="bi bi-x-lg me-1"></i>Reject</button>
                    </form>
                    <form action="{{ route('admin.feedback.status', $feedback) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="pending">
                        <button class="btn btn-outline-secondary w-100" type="submit"><i class="bi bi-clock me-1"></i>Mark pending</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
