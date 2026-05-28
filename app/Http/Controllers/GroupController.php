<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin) {
            $groups = Group::withCount('users')->get();
        } else {
            $groups = Auth::user()
                ->groups()
                ->withCount('users')
                ->get();
        }

        return view('groups.groups', compact('groups'));
    }

    public function create()
    {
        $users = User::all();
        return view('groups.create', ['users' => $users]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'date|nullable',
            'users' => 'array|nullable',
            'users.*' => 'exists:users,id',
        ]);

        $group = Group::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
        ]);
        if (!empty($validated['users'])) {
            $group->users()->attach($validated['users']);
        }

        return redirect()->route('groups.groups');
    }

    public function edit($id)
    {
        $users = User::all();
        $group = Group::findOrFail($id);
        return view('groups.editGroup', ['users' => $users, 'group' => $group]);

    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id',
        ]);

        $group = Group::findOrFail($id);

        $group->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
        ]);

        $group->users()->sync($validated['users'] ?? []);

        return redirect()->route('groups.groups');
    }

    public function delete($id)
    {
        $group = Group::findOrFail($id);
        $group->delete();
        return redirect()->route('groups.index');
    }
}
