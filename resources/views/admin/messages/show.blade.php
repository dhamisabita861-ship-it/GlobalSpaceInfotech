@extends('layouts.admin')

@section('title', 'Message Details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.messages.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to messages</a>
            <h1 class="h4 mt-2 mb-0">{{ $message->subject }}</h1>
        </div>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Message</span>
                    <span class="badge text-bg-{{ $message->status === 'new' ? 'danger' : ($message->status === 'replied' ? 'success' : 'secondary') }}">{{ ucfirst($message->status) }}</span>
                </div>
                <div class="card-body">
                    <div class="prose" style="font-size:.95rem">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="card-header">Sender</div>
                <div class="card-body small">
                    <div class="mb-2"><span class="text-muted">Name:</span> <strong>{{ $message->name }}</strong></div>
                    <div class="mb-2"><span class="text-muted">Email:</span> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                    @if ($message->phone)<div class="mb-2"><span class="text-muted">Phone:</span> {{ $message->phone }}</div>@endif
                    <div class="mb-0"><span class="text-muted">Received:</span> {{ $message->created_at->format('M j, Y H:i') }}</div>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="card-header">Update status</div>
                <div class="card-body">
                    <form action="{{ route('admin.messages.status', $message) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select mb-2">
                            @foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
                                <option value="{{ $value }}" @selected($message->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary w-100" type="submit">Save status</button>
                    </form>
                </div>
            </div>

            <div class="admin-card">
                <div class="card-body">
                    <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: '.$message->subject) }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-reply me-1"></i>Reply by email
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
