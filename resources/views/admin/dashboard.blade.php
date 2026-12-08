@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Dashboard</h1>
            <p class="text-muted small mb-0">Welcome back, {{ auth()->user()->name }}. Here is what is happening across the site.</p>
        </div>
        <div class="small text-muted">{{ now()->format('l, F j, Y') }}</div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ $stat['route'] }}" class="kpi d-block text-reset h-100">
                    <div class="kpi-icon"><i class="bi {{ $stat['icon'] }}"></i></div>
                    <strong>{{ number_format($stat['value']) }}</strong>
                    <span>{{ $stat['label'] }}</span>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="admin-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent contact messages</span>
                    <a href="{{ route('admin.messages.index') }}" class="small fw-semibold">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>From</th><th>Subject</th><th>Status</th><th>Received</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMessages as $message)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $message->name }}</div>
                                        <div class="small text-muted">{{ $message->email }}</div>
                                    </td>
                                    <td>{{ Str::limit($message->subject, 32) }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $message->status === 'new' ? 'danger' : ($message->status === 'replied' ? 'success' : 'secondary') }}">
                                            {{ ucfirst($message->status) }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $message->created_at->diffForHumans() }}</td>
                                    <td class="text-end"><a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-light">Open</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No messages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="admin-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Recent feedback</span>
                            <a href="{{ route('admin.feedback.index') }}" class="small fw-semibold">View all</a>
                        </div>
                        <div class="card-body">
                            @forelse ($recentFeedback as $item)
                                <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                                    <div>
                                        <div class="small fw-semibold">{{ $item->name }}</div>
                                        <div class="stars" style="font-size:.72rem">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <span class="badge text-bg-{{ $item->status === 'approved' ? 'success' : ($item->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($item->status) }}</span>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No feedback yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="admin-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Recent users</span>
                            <a href="{{ route('admin.users.index') }}" class="small fw-semibold">View all</a>
                        </div>
                        <div class="card-body">
                            @forelse ($recentUsers as $user)
                                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="avatar" style="width:32px;height:32px">
                                    <div class="min-w-0">
                                        <div class="small fw-semibold">{{ $user->name }}</div>
                                        <div class="small text-muted text-truncate" style="max-width:180px">{{ $user->email }}</div>
                                    </div>
                                    @if ($user->is_admin)<span class="badge text-bg-primary ms-auto">Admin</span>@endif
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No users yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-card mb-4">
                <div class="card-header">Quick actions</div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-2"></i> Add a service</a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-2"></i> Add a product</a>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-2"></i> Add a project</a>
                    <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-2"></i> Write a blog post</a>
                    <a href="{{ route('admin.team.create') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-2"></i> Add a team member</a>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-light btn-sm text-start"><i class="bi bi-envelope me-2"></i> Review messages</a>
                </div>
            </div>

            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent blog posts</span>
                    <a href="{{ route('admin.blog-posts.index') }}" class="small fw-semibold">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($recentPosts as $post)
                        <div class="py-2 border-bottom">
                            <a href="{{ route('admin.blog-posts.edit', $post) }}" class="small fw-semibold d-block text-reset">{{ Str::limit($post->title, 48) }}</a>
                            <div class="small text-muted">{{ optional($post->published_at)->format('M j, Y') }} · {{ $post->status ? 'Published' : 'Draft' }}</div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No posts yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
