@extends('layouts.app')

@section('title', 'All Tikets')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="bi bi-list-ul"></i> All Tickets
        </h4>
        <a href="{{ route('tikets.create') }}" class="btn btn-light">
            <i class="bi bi-plus-circle"></i> Create New Ticket
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($tikets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Title</th>
                            <th width="30%">Description</th>
                            <th width="12%">Status</th>
                            <th width="12%">Priority</th>
                            <th width="16%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tikets as $tiket)
                            <tr>
                                <td>{{ $tiket->id }}</td>
                                <td>
                                    <strong>{{ $tiket->title }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ Str::limit($tiket->description, 60) }}
                                    </small>
                                </td>
                                <td>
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
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('tikets.show', $tiket) }}" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('tikets.edit', $tiket) }}" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('tikets.destroy', $tiket) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger" 
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tikets->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h5 class="text-muted mt-3">No tickets found</h5>
                <p class="text-muted">Start by creating your first ticket</p>
                <a href="{{ route('tikets.create') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Create Ticket
                </a>
            </div>
        @endif
    </div>
</div>
@endsection