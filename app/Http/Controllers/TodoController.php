<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::orderByRaw("status = 'completed' ASC")
            ->orderByRaw("due_date IS NULL ASC")
            ->orderBy('due_date', 'asc')
            ->orderBy('created_date', 'desc')
            ->get();

        return view('todos.index', compact('todos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:normal,medium,high',
            'status' => 'required|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        // Parse date string into integer Unix timestamp
        $validated['due_date'] = $request->filled('due_date')
            ? strtotime($request->input('due_date'))
            : null;

        Todo::create($validated);

        return redirect()->route('todos.index')->with('success', 'To-Do item created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:normal,medium,high',
            'status' => 'required|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        // Parse date string into integer Unix timestamp
        $validated['due_date'] = $request->filled('due_date')
            ? strtotime($request->input('due_date'))
            : null;

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'To-Do item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'To-Do item deleted successfully!');
    }
}
