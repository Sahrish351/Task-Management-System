<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Remove constructor if exists
    
    public function index()
    {
        $user = Auth::user();
        
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->tasks()->where('status', Task::STATUS_COMPLETED)->count();
        $pendingTasks = $user->tasks()->where('status', Task::STATUS_PENDING)->count();
        $inProgressTasks = $user->tasks()->where('status', Task::STATUS_IN_PROGRESS)->count();
        
        // Recent tasks
        $recentTasks = $user->tasks()->latest()->take(5)->get();
        
        // Overdue tasks
        $overdueTasks = $user->tasks()
            ->where('due_date', '<', now())
            ->where('status', '!=', Task::STATUS_COMPLETED)
            ->count();
        
        return view('dashboard.index', compact(
            'totalTasks', 
            'completedTasks', 
            'pendingTasks', 
            'inProgressTasks',
            'recentTasks',
            'overdueTasks'
        ));
    }
}