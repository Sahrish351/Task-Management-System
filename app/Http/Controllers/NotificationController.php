<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function checkNotifications()
    {
        $user = Auth::user();
        $today = now()->format('Y-m-d');
        
        // Get tasks due today that are not completed
        $dueTodayTasks = $user->tasks()
            ->whereDate('due_date', $today)
            ->where('status', '!=', Task::STATUS_COMPLETED)
            ->get();
        
        $notifications = [];
        
        foreach ($dueTodayTasks as $task) {
            $notifications[] = [
                'id' => $task->id,
                'title' => $task->title,
                'message' => "Task '{$task->title}' is due today!",
                'due_date' => $task->due_date->format('M d, Y'),
                'priority' => $task->priority
            ];
        }
        
        return response()->json([
            'notifications' => $notifications,
            'count' => count($notifications)
        ]);
    }
}