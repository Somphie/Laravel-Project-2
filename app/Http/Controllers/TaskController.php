<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Group;
use App\Models\User;

class TaskController extends Controller
{
    public function index(Request $request, Group $group)
    {
        $tasksNietAf = $this->buildTaskQuery($group, 0);
        $tasksAf     = $this->buildTaskQuery($group, 1);

        $this->applyFilters($tasksNietAf, $request);
        $this->applyFilters($tasksAf, $request);

        return view('tickets.tasks', [
            'tasksNietAf' => $tasksNietAf->get(),
            'tasksAf'     => $tasksAf->get(),
            'group'       => $group,
            'users'       => User::all(),
        ]);
    }

    public function create(Group $group)
    {
        return view('tickets.form', [
            'group' => $group,
            'users' => User::all(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'naam'      => 'required|string|max:255',
            'content'   => 'nullable|string',
            'prioriteit'=> 'required|integer|min:0|max:2',
            'deadline'  => 'nullable|date',
            'group_id'  => 'required|exists:groups,id',
        ];

        if (Auth::user()->isAdmin) {
            $rules['user'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules);

        Task::create([
            'naam'      => $validated['naam'],
            'content'   => $validated['content'] ?? null,
            'prioriteit'=> $validated['prioriteit'],
            'deadline'  => $validated['deadline'] ?? null,
            'group_id'  => $validated['group_id'],
            'user_id'   => Auth::user()->isAdmin ? $validated['user'] : auth()->id(),
            'status'    => 0,
        ]);

        return redirect()->route('tickets.tasks', $validated['group_id']);
    }

    public function edit(Task $task)
    {
        return view('tickets.editForm', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'naam'      => 'required|string|max:255',
            'content'   => 'nullable|string',
            'prioriteit'=> 'required|integer|min:0|max:2',
            'deadline'  => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tickets.tasks', $task->group_id);
    }

    public function updateStatus(Request $request, Task $task)
    {
        $task->update($request->validate(['status' => 'required|boolean']));

        return redirect()->route('tickets.tasks', $task->group_id);
    }

    public function delete(Task $task)
    {
        $groupId = $task->group_id;
        $task->delete();

        return redirect()->route('tickets.tasks', $groupId);
    }

    private function buildTaskQuery(Group $group, int $status): Builder
    {
        return Task::query()
            ->leftJoin('users', 'tasks.user_id', '=', 'users.id')
            ->where('tasks.group_id', $group->id)
            ->where('tasks.status', $status)
            ->select('tasks.*', 'users.name as user_name');
    }

    private function applyFilters(Builder $query, Request $request): void
    {
        if ($request->filled('search')) {
            $query->where('tasks.naam', 'like', "%{$request->search}%");
        }

        $sortMap = [
            'prioriteit_Asc'  => ['tasks.prioriteit', 'asc'],
            'prioriteit_Desc' => ['tasks.prioriteit', 'desc'],
            'date_Asc'        => ['tasks.created_at', 'asc'],
            'date_Desc'       => ['tasks.created_at', 'desc'],
            'deadline_Asc'    => ['tasks.deadline', 'asc'],
            'deadline_Desc'   => ['tasks.deadline', 'desc'],
        ];

        [$column, $direction] = $sortMap[$request->query('sort')] ?? ['tasks.prioriteit', 'desc'];
        $query->orderBy($column, $direction);
    }
}
