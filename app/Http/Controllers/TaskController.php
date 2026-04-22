<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        // Filter by flair if a tab is clicked
        $currentFlair = $request->query('flair', 'all');
        
        if ($currentFlair !== 'all') {
            $tasks = Task::where('flair', $currentFlair)->latest()->get();
        } else {
            $tasks = Task::latest()->get();
        }

        return view('tasks.index', compact('tasks', 'currentFlair'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'flair' => 'required|in:ongoing,completed,incompleted,deprecated'
        ]);

        Task::create($request->all());

        return back()->with('success', 'Activity added beautifully!');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'flair' => 'required|in:ongoing,completed,incompleted,deprecated'
        ]);

        $task->update($request->all());

        return back()->with('success', 'Activity updated!');
    }

    public function destroy(Task $task)
    {
        $task->delete(); // The Purge

        return back()->with('success', 'Activity successfully purged!');
    }
}