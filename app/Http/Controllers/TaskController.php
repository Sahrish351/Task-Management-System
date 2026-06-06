<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Remove the constructor entirely
    // Laravel 13 automatically handles auth in routes
    
    public function index(Request $request)
{
    $query = Auth::user()->tasks();
    
    // Search filter
    if ($request->filled('search')) {
        $query->search($request->search);
    }
    
    // Status filter
    if ($request->filled('status')) {
        $query->ofStatus($request->status);
    }
    
    // Priority filter
    if ($request->filled('priority')) {
        $query->ofPriority($request->priority);
    }
    
    // Order by due date
    $query->orderBy('due_date', 'asc');
    
    // Pagination - 10 items per page
    $tasks = $query->paginate(10);
    
    return view('tasks.index', compact('tasks'));
}
    
    public function create()
    {
        return view('tasks.create');
    }
    
    public function store(StoreTaskRequest $request)
    {
        $task = Auth::user()->tasks()->create($request->validated());
        
        alert()->success('Success!', 'Task created successfully.');
        
        return redirect()->route('tasks.index');
    }
    
    public function show(Task $task)
    {
        $this->authorizeTask($task);
        return view('tasks.show', compact('task'));
    }
    
    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        return view('tasks.edit', compact('task'));
    }
    
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorizeTask($task);
        $task->update($request->validated());
        
        alert()->success('Success!', 'Task updated successfully.');
        
        return redirect()->route('tasks.index');
    }
    
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();
        
        alert()->success('Success!', 'Task deleted successfully.');
        
        return redirect()->route('tasks.index');
    }
    
    private function authorizeTask(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}