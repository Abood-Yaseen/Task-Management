<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['category', 'user'])->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Category::all();
        $users = User::all();

        return view('tasks.create', compact('categories', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'task created');
    }

    public function edit(Task $task)
    {
        $categories = Category::all();
        $users = User::all();

        return view('tasks.edit', compact('task', 'categories', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'task updated');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'task moved to archive');
    }

    public function trashed()
    {
        $tasks = Task::onlyTrashed()
            ->with(['category', 'user'])
            ->latest('deleted_at')
            ->get();

        return view('tasks.trashed', compact('tasks'));
    }

    public function restore($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->restore();

        return redirect()->route('tasks.trashed')->with('success', 'task restored');
    }

    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->forceDelete();

        return redirect()->route('tasks.trashed')->with('success', 'task deleted for ever');
    }
}