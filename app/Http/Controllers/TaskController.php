<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();
        
        if ($request->has('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }
        
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        $tasks = $query->latest()->get();
        
        return view('tasks', [
            'active' => 'tasks',
            'tasks' => $tasks,
            'categories' => ['All', 'Coding', 'Business', 'Design', 'Finance', 'Learning', 'Network']
        ]);
    }
}
