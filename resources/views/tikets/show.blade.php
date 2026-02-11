@extends('layouts.app')

@section('title', 'Tiket Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-eye"></i> Ticket Details
                </h4>
                <div>
                    <a href="{{ route('tikets.edit', $tiket) }}" class="btn btn-light btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('tikets.index') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Tiket ID:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-secondary">#{{ $tiket->id }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Title:</strong>
                    </div>
                    <div class="col-md-9">
                        <h5 class="mb-0">{{ $tiket->title }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Description:</strong>
                    </div>
                    <div class="col-md-9">
                        <p class="mb-0 text-muted">{{ $tiket->description }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Status:</strong>
                    </div>
                    <div class="col-md-9">
                        @if($tiket->status == 'open')
                            <span class="badge bg-info">
                                <i class="bi bi-folder2-open"></i> Open
                            </span>
                        @elseif($tiket->status == 'in_progress')
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-arrow-repeat"></i> In Progress
                            </span>
                        @else
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Closed
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Priority:</strong>
                    </div>
                    <div class="col-md-9">
                        @if($tiket->priority == 'high')
                            <span class="badge bg-danger">
                                <i class="bi bi-exclamation-triangle"></i> High
                            </span>
                        @elseif($tiket->priority == 'medium')
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-exclamation-circle"></i> Medium
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-info-circle"></i> Low
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Created At:</strong>
                    </div>
                    <div class="col-md-9">
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> 
                            {{ $tiket->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Updated At:</strong>
                    </div>
                    <div class="col-md-9">
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> 
                            {{ $tiket->updated_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2 justify-content-end">
                    <form action="{{ route('tikets.destroy', $tiket) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Tiket
                        </button>
                    </form>
                    <a href="{{ route('tikets.edit', $tiket) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Tiket
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection