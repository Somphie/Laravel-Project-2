<?php

namespace App\Http\Controllers;

use app\Models\Task;

abstract class Controller
{

    //user
    public function index() {
        return Task::query()
            ->where('user_id', 1)
            ->where('status', 0)
            ->orderBy('prioriteit', 'desc')
            ->get();

    }
    
    public function create(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|integer|min:0|max:2',
            'deadline' => 'nullable|date',
        ]);

        return Task::create($validated);

    }
    public function update() {}
    public function delete() {}
    public function search() {} 
    public function sortByPriority() {}

    //admin

    public function adminIndex() {}
    public function adminCreate() {}
    public function adminUpdate() {}
    public function adminDelete() {}
    public function adminSearch() {}
    public function adminSortByPriority() {}
    public function adminSortByUser() {}

}
