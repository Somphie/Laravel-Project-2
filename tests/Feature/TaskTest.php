<?php

use App\Models\User;
use App\Models\Task;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('testen of de index functie wel werkt', function () {
    $user = User::factory()->create();   

    Task::factory()->create([
        'user_id' => $user->id,
        'status' => 0,
    ]);
    $this->get('/tasks/1')
        ->assertStatus(302);
});