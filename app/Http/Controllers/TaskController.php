<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ Preferred for Intelephense
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the user's tasks.
     */
    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $pendingTasks = $user->tasks()->where('status', 'pending')->get();
    $completedTasks = $user->tasks()->where('status', 'completed')->get();

    return view('tasks.index', compact('pendingTasks', 'completedTasks'));
}


    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'due_date' => 'required|date',
    ]);

    $validated['user_id'] = Auth::id(); // ✅ Assign currently logged-in user

    Task::create($validated);

    return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
}



    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task)
{
    $this->authorize('update', $task);

    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'due_date'    => 'required|date',
        'status'      => 'required|in:pending,completed',
        'is_done'     => 'nullable|boolean',
    ]);

    $validated['is_done'] = $request->has('is_done');

    $task->update($validated);

    return redirect()->route('tasks.index')->with('success', 'Task updated!');
}


    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}
