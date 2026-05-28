<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\User;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::all();
        $groups = Group::withCount('users')->get();
        return view('groups.groups', compact('groups'));

    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        Group::create($validated);

        return redirect()->route('groups.index');
    }

    public function edit($id)
    {
        $group = Group::findOrFail($id);
        return view('groups.editGroup', compact('group'));

    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'string|max:255',
            'deadline' => 'date'
        ]);

        $group = Group::findOrFail($id);
        $group->update($validated);
        return redirect()->route('groups.groups');
    }

    public function delete($id)
    {
        $group = Group::findOrFail($id);
        $group->delete();
        return redirect()->route('groups.index');
    }
}
