<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::query()
            ->where('user_id', 1)
            ->where('status', 0)
            ->orderBy('prioriteit', 'desc')
            ->get();

        return view('tickets.tasks', compact('tasks'));
    }

    public function create()
    {
        return view('tickets.form');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
            'prioriteit' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
        ]);

        $validated['user_id'] = 1;
        $validated['status'] = 0;

        Task::create($validated);

        return redirect()->back();
    }
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tickets.editForm', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        // dd($task);

        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
            'prioriteit' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
        ]);



        // dd($validated);

        $task->update($validated);

        return redirect()->route('tickets.tasks');
    }
    public function delete()
    {
    }
    public function search()
    {
    }
    public function sortByPriority()
    {
    }

    //admin

    public function adminIndex()
    {
    }
    public function adminCreate()
    {
    }
    public function adminUpdate()
    {
    }
    public function adminDelete()
    {
    }
    public function adminSearch()
    {
    }
    public function adminSortByPriority()
    {
    }
    public function adminSortByUser()
    {
    }

}
