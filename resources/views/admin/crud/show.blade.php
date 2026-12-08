@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.'.$resource.'.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to list</a>
            <h1 class="h4 mt-2 mb-0">{{ $title }}</h1>
        </div>
        <div class="d-flex gap-2">
            @if ($show_edit ?? true)
                <a href="{{ route('admin.'.$resource.'.edit', $model) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            @endif
            <form action="{{ route('admin.'.$resource.'.destroy', $model) }}" method="POST" onsubmit="return confirm('Delete this record permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @if ($image)
            <div class="col-lg-4">
                <div class="admin-card p-3">
                    <img src="{{ $image }}" alt="{{ $title }}" class="thumb-lg w-100">
                </div>
            </div>
        @endif

        <div class="{{ $image ? 'col-lg-8' : 'col-12' }}">
            <div class="admin-card">
                <div class="card-header">Details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        @foreach ($fields as $label => $value)
                            <dt class="col-sm-4 text-muted fw-normal">{{ $label }}</dt>
                            <dd class="col-sm-8">
                                @if (blank($value))
                                    <span class="text-muted">—</span>
                                @else
                                    {!! nl2br(e($value)) !!}
                                @endif
                            </dd>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
