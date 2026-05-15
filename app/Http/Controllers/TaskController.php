<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        
        $tasks = Task::latest()->get(); 
        return view('todo', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate(['text' => 'required|string|max:255']);
        
        Task::create(['text' => $request->text]);
        
        return redirect()->back();
    }

    public function toggle(Task $task)
    {
        
        $task->update(['completed' => !$task->completed]);
        
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        
        return redirect()->back();
    }
}
