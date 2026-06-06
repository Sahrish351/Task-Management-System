@extends('layouts.app')

@section('title', 'Tasks Management')
@section('subtitle', 'Manage and organize your tasks efficiently')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="font-weight: 700; color: #0f172a;">My Tasks</h2>
            <p class="text-muted mb-0">
                <i class="fas fa-tasks me-1"></i> 
                Total {{ $tasks->total() }} task(s)
            </p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn-primary-gradient text-decoration-none">
            <i class="fas fa-plus me-2"></i> Create New Task
        </a>
    </div>

    <!-- Search & Filter Bar with Buttons -->
    <div class="filter-bar mb-4">
        <form method="GET" action="{{ route('tasks.index') }}" id="filterForm">
            <div class="row g-3">
                <!-- Search Field -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-search me-1" style="color: #4361ee;"></i> Search Tasks
                    </label>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           value="{{ request('search') }}" 
                           placeholder="Search by title..."
                           style="border-radius: 12px;">
                </div>
                
                <!-- Status Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-filter me-1" style="color: #4361ee;"></i> Status
                    </label>
                    <select name="status" class="form-select" style="border-radius: 12px;">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                    </select>
                </div>
                
                <!-- Priority Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-flag me-1" style="color: #4361ee;"></i> Priority
                    </label>
                    <select name="priority" class="form-select" style="border-radius: 12px;">
                        <option value="">All Priority</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>🔴 High</option>
                    </select>
                </div>
                
                <!-- Buttons -->
                <div class="col-md-2 d-flex gap-2 align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 12px; background: linear-gradient(135deg, #4361ee, #7209b7); border: none;">
                        <i class="fas fa-search me-2"></i> Search
                    </button>
                </div>
            </div>
            
            <!-- Active Filters & Clear Button -->
            @if(request()->anyFilled(['search', 'status', 'priority']))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="text-muted small">Active Filters:</span>
                                @if(request('search'))
                                    <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                        <i class="fas fa-search me-1"></i> "{{ request('search') }}"
                                    </span>
                                @endif
                                @if(request('status'))
                                    <span class="badge bg-info bg-opacity-10 text-info p-2">
                                        <i class="fas fa-filter me-1"></i> {{ ucfirst(str_replace('_', ' ', request('status'))) }}
                                    </span>
                                @endif
                                @if(request('priority'))
                                    <span class="badge bg-warning bg-opacity-10 text-warning p-2">
                                        <i class="fas fa-flag me-1"></i> {{ ucfirst(request('priority')) }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="fas fa-times me-1"></i> Clear All
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </form>
    </div>

    <!-- Tasks Table -->
    @if($tasks->count() > 0)
        <div class="section-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Task Details</th>
                            <th width="15%">Status</th>
                            <th width="15%">Priority</th>
                            <th width="15%">Due Date</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $index => $task)
                        <tr>
                            <td class="fw-semibold">{{ $tasks->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong class="mb-1" style="color: #0f172a;">
                                        {{ \Str::limit($task->title, 50) }}
                                    </strong>
                                    @if($task->description)
                                        <small class="text-muted">
                                            <i class="fas fa-align-left me-1" style="font-size: 10px;"></i>
                                            {{ \Str::limit($task->description, 60) }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($task->status == 'pending')
                                    <span class="badge-custom badge-pending">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @elseif($task->status == 'in_progress')
                                    <span class="badge-custom badge-progress">
                                        <i class="fas fa-sync-alt me-1"></i> In Progress
                                    </span>
                                @else
                                    <span class="badge-custom badge-completed">
                                        <i class="fas fa-check-circle me-1"></i> Completed
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($task->priority == 'low')
                                    <span class="badge-custom badge-low">
                                        <i class="fas fa-arrow-down me-1"></i> Low
                                    </span>
                                @elseif($task->priority == 'medium')
                                    <span class="badge-custom badge-medium">
                                        <i class="fas fa-minus me-1"></i> Medium
                                    </span>
                                @else
                                    <span class="badge-custom badge-high">
                                        <i class="fas fa-arrow-up me-1"></i> High
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($task->due_date->isPast() && $task->status != 'completed')
                                    <div class="text-danger fw-semibold">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $task->due_date->format('M d, Y') }}
                                        <br><small>Overdue!</small>
                                    </div>
                                @else
                                    <div>
                                        <i class="far fa-calendar-alt me-1 text-muted"></i>
                                        {{ $task->due_date->format('M d, Y') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group gap-2">
                                    <a href="{{ route('tasks.show', $task) }}" 
                                       class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" 
                                       class="btn btn-sm btn-outline-warning rounded-pill px-3"
                                       title="Edit Task">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3 delete-btn" 
                                            data-id="{{ $task->id }}" 
                                            data-title="{{ $task->title }}"
                                            title="Delete Task">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                
                                <form id="delete-form-{{ $task->id }}" 
                                      action="{{ route('tasks.destroy', $task) }}" 
                                      method="POST" 
                                      style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-4 border-top">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="text-muted small">
                            <i class="fas fa-chart-line me-1"></i>
                            Showing <strong>{{ $tasks->firstItem() ?? 0 }}</strong> 
                            to <strong>{{ $tasks->lastItem() ?? 0 }}</strong> 
                            of <strong>{{ $tasks->total() }}</strong> tasks
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            {{ $tasks->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="section-card">
            <div class="empty-state">
                <div class="mb-4">
                    <i class="fas fa-clipboard-list" style="font-size: 80px; color: #cbd5e1;"></i>
                </div>
                <h4 class="mb-2" style="color: #475569;">No tasks found</h4>
                <p class="text-muted mb-4">
                    @if(request()->anyFilled(['search', 'status', 'priority']))
                        No tasks match your filter criteria. Try adjusting your search.
                    @else
                        Get started by creating your first task.
                    @endif
                </p>
                @if(request()->anyFilled(['search', 'status', 'priority']))
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">
                        <i class="fas fa-times me-2"></i> Clear All Filters
                    </a>
                @else
                    <a href="{{ route('tasks.create') }}" class="btn-primary-gradient text-decoration-none">
                        <i class="fas fa-plus me-2"></i> Create Your First Task
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    /* Improved Filter Bar */
    .filter-bar {
        background: white;
        border-radius: 20px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    
    /* Form Controls */
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67,97,238,0.1);
        outline: none;
    }
    
    /* Button Styles */
    .btn-primary {
        background: linear-gradient(135deg, #4361ee, #7209b7);
        border: none;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67,97,238,0.3);
    }
    
    .btn-outline-danger {
        border-radius: 50px;
        padding: 5px 15px;
        font-size: 13px;
    }
    
    /* Badge Styles */
    .badge-custom {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .badge-pending { background: #fef3c7; color: #d97706; }
    .badge-progress { background: #dbeafe; color: #2563eb; }
    .badge-completed { background: #d1fae5; color: #059669; }
    .badge-low { background: #d1fae5; color: #059669; }
    .badge-medium { background: #fef3c7; color: #d97706; }
    .badge-high { background: #fee2e2; color: #dc2626; }
    
    /* Active Filter Badges */
    .bg-primary.bg-opacity-10 {
        background-color: rgba(67, 97, 238, 0.1) !important;
    }
    
    /* Section Card */
    .section-card {
        background: white;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    
    /* Modern Table */
    .modern-table {
        width: 100%;
    }
    
    .modern-table thead th {
        padding: 16px 20px;
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modern-table tbody td {
        padding: 16px 20px;
        color: #334155;
        font-size: 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .modern-table tbody tr:hover {
        background: #f8fafc;
        cursor: pointer;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    /* Pagination */
    .pagination {
        margin: 0;
        gap: 6px;
    }
    
    .pagination .page-item {
        list-style: none;
    }
    
    .pagination .page-link {
        border: none;
        padding: 8px 15px;
        border-radius: 12px !important;
        color: #475569;
        font-weight: 500;
        transition: all 0.3s;
        background: #f8fafc;
        font-size: 14px;
    }
    
    .pagination .page-link:hover {
        background: linear-gradient(135deg, #4361ee, #7209b7);
        color: white;
        transform: translateY(-2px);
    }
    
    .pagination .active .page-link {
        background: linear-gradient(135deg, #4361ee, #7209b7);
        color: white;
        box-shadow: 0 4px 12px rgba(67,97,238,0.3);
    }
    
    .pagination .disabled .page-link {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .filter-bar {
            padding: 16px;
        }
        
        .btn-primary {
            width: 100%;
        }
    }
    
    /* Button Primary Gradient */
    .btn-primary-gradient {
        background: linear-gradient(135deg, #4361ee, #7209b7);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-primary-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(67,97,238,0.3);
        color: white;
    }
</style>
@endpush

@push('scripts')
<script>
    // SweetAlert Delete Confirmation
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const taskId = this.dataset.id;
            const taskTitle = this.dataset.title;
            
            Swal.fire({
                title: 'Delete Task?',
                html: `Are you sure you want to delete "<strong style="color: #dc2626;">${taskTitle}</strong>"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash me-2"></i> Yes, delete it!',
                cancelButtonText: '<i class="fas fa-times me-2"></i> Cancel',
                customClass: {
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${taskId}`).submit();
                }
            });
        });
    });
</script>
@endpush