<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        // Apply filter
        if ($request->has('filter') && $request->filter !== 'all') {
            $query->where('priority', $request->filter);
        }

        // Apply sort
        $sortBy = $request->get('sort', 'priority');
        if ($sortBy === 'priority') {
            $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')");
        } else {
            $query->orderBy('title');
        }

        $tasks = $query->get()->groupBy('status');

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'priority' => 'required|in:low,medium,high'
        ]);

        $validated['description'] = $validated['description'] ?? 'No description';

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task added successfully');
    }

    public function edit(Task $task)
    {
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required|in:todo,inprogress,done',
            'priority' => 'required|in:low,medium,high'
        ]);

        $validated['description'] = $validated['description'] ?? 'No description';

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,inprogress,done'
        ]);

        $task->update($validated);
        return response()->json(['success' => true]);
    }

    public function clearCompleted()
    {
        Task::where('status', 'done')->delete();
        return redirect()->route('tasks.index')->with('success', 'Completed tasks cleared');
    }
}