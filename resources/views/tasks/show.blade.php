@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-eye me-2 text-info"></i>Task Details
                        </h4>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Tasks
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Title -->
                    <div class="mb-4">
                        <h5 class="text-muted mb-2">Title</h5>
                        <h3 class="mb-0">{{ $task->title }}</h3>
                    </div>
                    
                    <!-- Status & Priority Badges -->
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <span class="badge bg-{{ App\Models\Task::getStatusBadgeColor($task->status) }} fs-6 p-2">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Priority</h6>
                                <span class="badge bg-{{ App\Models\Task::getPriorityBadgeColor($task->priority) }} fs-6 p-2">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Due Date -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Due Date</h6>
                        @if($task->due_date->isPast() && $task->status != 'completed')
                            <div class="alert alert-danger mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Overdue!</strong> This task was due on {{ $task->due_date->format('F d, Y') }}
                            </div>
                        @else
                            <p class="fs-5">{{ $task->due_date->format('F d, Y') }}</p>
                        @endif
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Description</h6>
                        @if($task->description)
                            <div class="p-3 bg-light rounded">
                                <p class="mb-0">{{ $task->description }}</p>
                            </div>
                        @else
                            <p class="text-muted">No description provided.</p>
                        @endif
                    </div>
                    
                    <!-- Metadata -->
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    Created: {{ $task->created_at->format('F d, Y - h:i A') }}
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">
                                    Last Updated: {{ $task->updated_at->format('F d, Y - h:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Task
                        </a>
                        <button type="button" class="btn btn-danger" id="deleteBtn">
                            <i class="fas fa-trash me-2"></i>Delete Task
                        </button>
                        
                        <form id="delete-form" action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteBtn')?.addEventListener('click', function() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form').submit();
            }
        });
    });
</script>
@endpush