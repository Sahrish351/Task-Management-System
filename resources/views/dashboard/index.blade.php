@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your task analytics')

@section('content')

@php
    $today = now()->format('Y-m-d');
    $dueTodayTasks = Auth::user()->tasks()
        ->whereDate('due_date', $today)
        ->where('status', '!=', 'completed')
        ->get();
@endphp

@if($dueTodayTasks->count() > 0)
<div class="alert alert-warning alert-dismissible fade show mb-4" style="border-radius: 16px; border-left: 4px solid #ffb703; background: #fef3c7;">
    <div class="d-flex align-items-center">
        <i class="fas fa-bell me-3 fs-4 text-warning"></i>
        <div>
            <strong class="text-dark">⚠️ Attention!</strong> 
            <span class="text-dark">You have <strong class="text-danger">{{ $dueTodayTasks->count() }}</strong> task(s) due today!</span>
            <ul class="mb-0 mt-2">
                @foreach($dueTodayTasks as $task)
                    <li>
                        <a href="{{ route('tasks.show', $task) }}" class="text-dark fw-semibold">
                            {{ $task->title }}
                        </a> 
                        <span class="text-danger">- Due today!</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

<!-- Stats Grid -->
<div class="stats-grid fade-in-up">
    <div class="stat-card blue">
        <div class="stat-header">
            <span class="stat-title">Total Tasks</span>
            <div class="stat-icon blue">
                <i class="fas fa-folder"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalTasks }}</div>
        <div class="stat-trend">
            <i class="fas fa-chart-line"></i> All time
        </div>
    </div>
    
    <div class="stat-card green">
        <div class="stat-header">
            <span class="stat-title">Completed</span>
            <div class="stat-icon green">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
        <div class="stat-value">{{ $completedTasks }}</div>
        <div class="stat-trend">
            <i class="fas fa-arrow-up"></i> {{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}% of total
        </div>
    </div>
    
    <div class="stat-card orange">
        <div class="stat-header">
            <span class="stat-title">Pending</span>
            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-value">{{ $pendingTasks }}</div>
        <div class="stat-trend">
            <i class="fas fa-exclamation"></i> Need attention
        </div>
    </div>
    
    <div class="stat-card purple">
        <div class="stat-header">
            <span class="stat-title">In Progress</span>
            <div class="stat-icon purple">
                <i class="fas fa-spinner"></i>
            </div>
        </div>
        <div class="stat-value">{{ $inProgressTasks }}</div>
        <div class="stat-trend">
            <i class="fas fa-sync"></i> Active tasks
        </div>
    </div>
</div>

<!-- Progress Row -->
<div class="row g-4 mb-4 fade-in-up" style="animation-delay: 0.1s;">
    <div class="col-md-6">
        <div class="section-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-chart-line me-2" style="color: #4361ee;"></i> Progress Overview</h3>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span>Completion Rate</span>
                    <strong>{{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%</strong>
                </div>
                <div class="progress mb-4" style="height: 12px; border-radius: 10px;">
                    <div class="progress-bar" style="width: {{ $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0 }}%; background: linear-gradient(90deg, #4361ee, #7209b7); border-radius: 10px;"></div>
                </div>
                
                <div class="row text-center mt-4">
                    <div class="col-4">
                        <div style="font-size: 28px; font-weight: 700; color: #4361ee;">{{ $totalTasks }}</div>
                        <small class="text-muted">Total</small>
                    </div>
                    <div class="col-4">
                        <div style="font-size: 28px; font-weight: 700; color: #059669;">{{ $completedTasks }}</div>
                        <small class="text-muted">Done</small>
                    </div>
                    <div class="col-4">
                        <div style="font-size: 28px; font-weight: 700; color: #dc2626;">{{ $overdueTasks }}</div>
                        <small class="text-muted">Overdue</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="section-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-trophy me-2" style="color: #ffb703;"></i> Quick Stats</h3>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="bg-light p-3 rounded-4 text-center">
                            <i class="fas fa-calendar-alt fs-2 mb-2" style="color: #4361ee;"></i>
                            <h6 class="text-muted mb-1">Productivity</h6>
                            <h4 class="mb-0 fw-bold">{{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light p-3 rounded-4 text-center">
                            <i class="fas fa-chart-simple fs-2 mb-2" style="color: #7209b7;"></i>
                            <h6 class="text-muted mb-1">Active Tasks</h6>
                            <h4 class="mb-0 fw-bold">{{ $pendingTasks + $inProgressTasks }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Tasks Section -->
<div class="section-card fade-in-up" style="animation-delay: 0.2s;">
    <div class="card-header-custom">
        <h3><i class="fas fa-history me-2" style="color: #4361ee;"></i> Recent Activities</h3>
        <a href="{{ route('tasks.index') }}" class="btn-outline-custom text-decoration-none">
            View All <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
    
    @if($recentTasks->count() > 0)
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTasks as $task)
                    <tr>
                        <td>
                            <strong>{{ \Str::limit($task->title, 45) }}</strong>
                            @if($task->description)
                                <div><small class="text-muted">{{ \Str::limit($task->description, 40) }}</small></div>
                            @endif
                        </td>
                        <td>
                            @if($task->status == 'pending')
                                <span class="badge-custom badge-pending"><i class="fas fa-clock"></i> Pending</span>
                            @elseif($task->status == 'in_progress')
                                <span class="badge-custom badge-progress"><i class="fas fa-play"></i> In Progress</span>
                            @else
                                <span class="badge-custom badge-completed"><i class="fas fa-check"></i> Completed</span>
                            @endif
                        </td>
                        <td>
                            @if($task->priority == 'low')
                                <span class="badge-custom badge-low"><i class="fas fa-arrow-down"></i> Low</span>
                            @elseif($task->priority == 'medium')
                                <span class="badge-custom badge-medium"><i class="fas fa-minus"></i> Medium</span>
                            @else
                                <span class="badge-custom badge-high"><i class="fas fa-arrow-up"></i> High</span>
                            @endif
                        </td>
                        <td>
                            @if($task->due_date->isPast() && $task->status != 'completed')
                                <span class="text-danger"><i class="fas fa-exclamation-circle"></i> {{ $task->due_date->format('M d, Y') }}</span>
                            @else
                                <span><i class="far fa-calendar-alt me-1"></i> {{ $task->due_date->format('M d, Y') }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h4>No tasks yet</h4>
            <p class="text-muted">Get started by creating your first task</p>
            <a href="{{ route('tasks.create') }}" class="btn-primary-gradient text-decoration-none d-inline-block mt-3">
                <i class="fas fa-plus me-2"></i> Create Task
            </a>
        </div>
    @endif
</div>
@endsection