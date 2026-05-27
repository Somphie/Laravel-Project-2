<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        return view('groups.index');
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'string|max:255',
            'deadline' => 'date'
        ]);

        Group::create($validated);
        return redirect()->route('groups.index');
    }

    public function edit($id)
    {
        $group = Group::findOrFail($id);
        return view('groups.edit', compact('group'));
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
        return redirect()->route('groups.index');
    }

    public function delete($id)
    {
        $group = Group::findOrFail($id);
        $group->delete();
        return redirect()->route('groups.index');
    }
}
