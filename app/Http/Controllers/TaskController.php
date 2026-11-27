<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::where('is_archived', false)
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function dashboard(): View
    {
        $tasks = Task::where('is_archived', false)
            ->latest()
            ->get();

        $totalTasks = $tasks->count();
        $pendingTasks = $tasks->where('status', 'pending')->count();
        $completedTasks = $tasks->where('status', 'done')->count();
        $recentTasks = $tasks->take(5);

        return view('dashboard', compact(
            'totalTasks',
            'pendingTasks',
            'completedTasks',
            'recentTasks'
        ));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
        ]);

        Task::create([
            'title' => $validated['title'],
            'status' => 'pending',
            'is_archived' => false,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:pending,done'],
        ]);

        $oldStatus = $task->status;

        $task->update($validated);

        if (
            $oldStatus !== 'done' &&
            $task->status === 'done' &&
            $task->wasChanged('status')
        ) {
            Mail::to(env('MAIL_TASK_RECIPIENT', 'narmandy@example.com'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->update([
            'is_archived' => true,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully.');
    }
}