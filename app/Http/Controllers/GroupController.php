<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Auth::user()->isAdmin
            ? Group::withCount('users')->get()
            : Auth::user()->groups()->withCount('users')->get();

        return view('groups.groups', compact('groups'));
    }

    public function create()
    {
        return view('groups.create', ['users' => User::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'    => 'nullable|date',
            'users'       => 'nullable|array',
            'users.*'     => 'exists:users,id',
        ]);

        $group = Group::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'deadline'    => $validated['deadline'] ?? null,
        ]);

        if (!empty($validated['users'])) {
            $group->users()->attach($validated['users']);
        }

        return redirect()->route('groups.groups');
    }

    public function edit(Group $group)
    {
        return view('groups.editGroup', [
            'users' => User::all(),
            'group' => $group,
        ]);
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'deadline'    => 'nullable|date',
            'users'       => 'nullable|array',
            'users.*'     => 'exists:users,id',
        ]);

        $group->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'deadline'    => $validated['deadline'] ?? null,
        ]);

        $group->users()->sync($validated['users'] ?? []);

        return redirect()->route('groups.groups');
    }

    public function delete(Group $group)
    {
        $group->delete();
        return redirect()->route('groups.groups');
    }
}
