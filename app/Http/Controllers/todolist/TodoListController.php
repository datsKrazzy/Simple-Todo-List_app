<?php

namespace App\Http\Controllers\todolist;

use App\Http\Controllers\Controller;
use App\Models\TodoList;
use App\Http\Requests\Todolist\StoreTodoListRequest;
use App\Http\Requests\Todolist\UpdateTodoListRequest;
use Inertia\Inertia;
use Illuminate\Http\Request;

class TodoListController extends Controller 
{
    // Show all todo lists for the logged-in user
    public function index(Request $request)
    {
        $todos = $request->user()
                         ->todoLists()
                         ->latest()
                         ->get();

        //  Return JSON for API, Inertia for web
        if ($request->wantsJson()) {
            return response()->json($todos);
        }

        return Inertia::render('Dashboard', [
            'items' => $todos, 
        ]);
    }

    // Store new todo
    public function store(StoreTodoListRequest $request)
    {
        $todo = $request->user()->todoLists()->create($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Task added successfully!',
                'todo' => $todo,
            ], 201);
        }

        return redirect()->route('tasks.index') // 👈 fixed
                         ->with('message', 'Task added successfully!');
    }

    // Update todo
    public function update(Request $request, TodoList $todoList)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $todoList->update($data);

    if ($request->wantsJson()) {
        return response()->json([
            'message' => 'Task updated successfully!',
            'todo' => $todoList,
        ]);
    }

    return redirect()->route('tasks.index')
                     ->with('message', 'Task updated successfully!');
}

    // Delete todo
    public function destroy(Request $request, TodoList $todoList)
    {
        $todoList->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Task removed.']);
        }

        return redirect()->route('tasks.index') // 👈 fixed
                         ->with('message', 'Task removed.');
    }
}
