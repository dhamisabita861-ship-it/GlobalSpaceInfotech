@extends('layouts.admin')

@section('title', 'Team Members')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Team Members</h1>
            <p class="text-muted small mb-0">Manage the people shown on the public team page.</p>
        </div>
        <a href="{{ route('admin.team.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add team member</a>
    </div>

    <form action="{{ route('admin.team.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search team…">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            @if ($search)<a href="{{ route('admin.team.index') }}" class="btn btn-light">Clear</a>@endif
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>Member</th><th>Position</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($team as $member)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="thumb rounded-circle">
                                    <div>
                                        <div class="fw-semibold">{{ $member->name }}</div>
                                        <div class="small text-muted">{{ $member->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $member->position }}</td>
                            <td><span class="badge text-bg-{{ $member->status ? 'success' : 'secondary' }}">{{ $member->status ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.team.show', $member) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this team member?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No team members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $team->links() }}</div>
@endsection
