<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class CheckDueTasks extends Command
{
    protected $signature = 'tasks:check-due';
    protected $description = 'Check for tasks due today and send notifications';

    public function handle()
    {
        $today = now()->format('Y-m-d');
        
        $dueTasks = Task::whereDate('due_date', $today)
            ->where('status', '!=', 'completed')
            ->get();
        
        foreach ($dueTasks as $task) {
            // Log notification (you can also send email here)
            $this->info("Task due: {$task->title} for user {$task->user->email}");
        }
        
        $this->info("Found {$dueTasks->count()} tasks due today.");
        
        return Command::SUCCESS;
    }
}