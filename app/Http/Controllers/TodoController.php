<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(): View
    {
        $todos = Todo::select(['id', 'title', 'is_done'])->latest()->latest('id')->simplePaginate(50);

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Todo::create($validated);

        return redirect()->route('todos.index');
    }

    public function update(Todo $todo): RedirectResponse
    {
        $todo->update(['is_done' => ! $todo->is_done]);

        return redirect()->back(fallback: route('todos.index'));
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return redirect()->back(fallback: route('todos.index'));
    }
}
