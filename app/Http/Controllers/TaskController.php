<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Group;

class TaskController extends Controller
{
    public function index(Request $request, Group $group)
    {
        // if (Auth::user()->isAdmin) {
        //     return $this->adminIndex($request);
        // }

        $sort = $request->query('sort');

        $tasksNietAf = Task::query()
            ->where('group_id', $group->id)
            ->where('status', 0);

        $tasksAf = Task::query()
            ->where('group_id', $group->id)
            ->where('status', 1);

        if ($request->search) {
            $tasksNietAf->where('naam', 'like', "%{$request->search}%");
            $tasksAf->where('naam', 'like', "%{$request->search}%");
        }

        switch ($sort) {
            case 'prioriteit_Asc':
                $tasksNietAf->orderBy('prioriteit', 'asc');
                $tasksAf->orderBy('prioriteit', 'asc');
                break;

            case 'prioriteit_Desc':
                $tasksNietAf->orderBy('prioriteit', 'desc');
                $tasksAf->orderBy('prioriteit', 'desc');
                break;

            case 'date_Asc':
                $tasksNietAf->orderBy('created_at', 'asc');
                $tasksAf->orderBy('created_at', 'asc');
                break;

            case 'date_Desc':
                $tasksNietAf->orderBy('created_at', 'desc');
                $tasksAf->orderBy('created_at', 'desc');
                break;

            case 'deadline_Asc':
                $tasksNietAf->orderBy('deadline', 'asc');
                $tasksAf->orderBy('deadline', 'asc');
                break;

            case 'deadline_Desc':
                $tasksNietAf->orderBy('deadline', 'desc');
                $tasksAf->orderBy('deadline', 'desc');
                break;

            default:
                $tasksNietAf->orderBy('prioriteit', 'desc');
                $tasksAf->orderBy('prioriteit', 'desc');
                break;
        }

        return view('tickets.tasks', [
            'tasksNietAf' => $tasksNietAf->get(),
            'tasksAf' => $tasksAf->get(),
            'group' => $group
        ]);
    }

    public function create(Group $group)
    {
        return view('tickets.form', compact('group'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->isAdmin) {
            return $this->adminStore($request);
        }

        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
            'prioriteit' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
            'group_id' => 'required|exists:groups,id',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 0;

        Task::create($validated);

        return redirect()->route('tickets.tasks', $validated['group_id']);
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tickets.editForm', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
            'prioriteit' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tickets.tasks', $task->group_id);
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|boolean',
        ]);

        $task->update($validated);

        return redirect()->route('tickets.tasks', $task->group_id);
    }

    public function delete($id)
    {
        $task = Task::findOrFail($id);

        $groupId = $task->group_id;
        $task->delete();

        return redirect()->route('tickets.tasks', $groupId);
    }

    // ADMIN

    // public function adminIndex(Request $request)
    // {
    //     $sort = $request->query('sort');
    //     $search = $request->query('search');
    //     $userFilter = $request->query('user');

    //     $tasksNietAf = Task::query()
    //         ->with('user')
    //         ->where('status', 0)
    //         ->when($search, function ($q) use ($search) {
    //             $q->where(function ($query) use ($search) {
    //                 $query->where('naam', 'like', "%{$search}%")
    //                     ->orWhere('content', 'like', "%{$search}%");
    //             });
    //         })
    //         ->when($userFilter, function ($q) use ($userFilter) {
    //             $q->where('user_id', $userFilter);
    //         });

    //     $tasksAf = Task::query()
    //         ->with('user')
    //         ->where('status', 1)
    //         ->when($search, function ($q) use ($search) {
    //             $q->where(function ($query) use ($search) {
    //                 $query->where('naam', 'like', "%{$search}%")
    //                     ->orWhere('content', 'like', "%{$search}%");
    //             });
    //         })
    //         ->when($userFilter, function ($q) use ($userFilter) {
    //             $q->where('user_id', $userFilter);
    //         });

    //     switch ($sort) {
    //         case 'prioriteit_Asc':
    //             $tasksNietAf->orderBy('prioriteit', 'asc');
    //             $tasksAf->orderBy('prioriteit', 'asc');
    //             break;

    //         case 'prioriteit_Desc':
    //             $tasksNietAf->orderBy('prioriteit', 'desc');
    //             $tasksAf->orderBy('prioriteit', 'desc');
    //             break;

    //         case 'date_Asc':
    //             $tasksNietAf->orderBy('created_at', 'asc');
    //             $tasksAf->orderBy('created_at', 'asc');
    //             break;

    //         case 'date_Desc':
    //             $tasksNietAf->orderBy('created_at', 'desc');
    //             $tasksAf->orderBy('created_at', 'desc');
    //             break;

    //         case 'deadline_Asc':
    //             $tasksNietAf->orderBy('deadline', 'asc');
    //             $tasksAf->orderBy('deadline', 'asc');
    //             break;

    //         case 'deadline_Desc':
    //             $tasksNietAf->orderBy('deadline', 'desc');
    //             $tasksAf->orderBy('deadline', 'desc');
    //             break;

    //         default:
    //             $tasksNietAf->orderBy('prioriteit', 'desc');
    //             $tasksAf->orderBy('prioriteit', 'desc');
    //             break;
    //     }

    //     return view('tickets.tasks', [
    //         'tasksNietAf' => $tasksNietAf->get(),
    //         'tasksAf' => $tasksAf->get()
    //     ]);
    // }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
            'prioriteit' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
            'user' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        $validated['user_id'] = $validated['user'];
        $validated['status'] = 0;

        Task::create($validated);

        return redirect()->route('tickets.tasks', $validated['group_id']);
    }
}