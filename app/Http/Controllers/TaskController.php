<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller {
    public function index() {
        $tasks = Task::with(['user', 'category'])->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create() {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate(['title' => 'required', 'category_id' => 'required|exists:categories,id']);
        $data = $request->all();
        $data['user_id'] = auth()->id();
        Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Task Added!');
    }

    public function destroy(Task $task) {
        $task->delete(); // Soft Delete
        return back()->with('success', 'Moved to Archive');
    }

    public function trashed() {
        $tasks = Task::onlyTrashed()->get();
        return view('tasks.trashed', compact('tasks'));
    }

    public function restore($id) {
        Task::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Task Restored');
    }

    public function forceDelete($id) {
        Task::withTrashed()->findOrFail($id)->forceDelete();
        return back()->with('success', 'Deleted Permanently');
    }
}