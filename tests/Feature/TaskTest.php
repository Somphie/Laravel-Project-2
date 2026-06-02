<?php

use App\Models\User;
use App\Models\Task;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('testen of de index functie wel werkt', function () {
    $user = User::factory()->create();   

    Task::factory()->create([
        // 'user_id' => $user->id,
        // 'status' => 0,
    ]);
    $this->get('/tasks/1')
        ->assertStatus(302);
});

test('dit laad de create pagina en werkt lets gooo', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->get('/form/' . $group->id)
        ->assertStatus(200)
        ->assertViewIs('tickets.form')
        ->assertViewHas('group', function ($passedGroup) use ($group) {
            return $passedGroup->id === $group->id;
        });
});

test('store slaat een taak op en redirect naar de juiste pagina OOK admin functie moet je gewoon isAdmin true of false doen', function () {
    $user = User::factory()->create(['isAdmin' => true]);
    $group = Group::factory()->create();

    $this->actingAs($user);

    $data = [
        'naam' => 'de take',
        'content' => 'Beschrijving',
        'prioriteit' => 1,
        'deadline' => '2026-12-31',
        'group_id' => $group->id,
        'user' => $user->id,
    ];

    $response = $this->post('/form/1/create', $data);

    $response->assertRedirect(route('tickets.tasks', $group->id));

    $this->assertDatabaseHas('tasks', [
        'naam' => 'de take',
        'content' => 'Beschrijving',
        'prioriteit' => 1,
        'group_id' => $group->id,
        'user_id' => $user->id,
        'status' => 0,
    ]);
});

test('laat de juiste task zien!!!', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create([
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get('/tasks/' . $task->id . '/edit')
        ->assertStatus(200)
        ->assertViewIs('tickets.editForm')
        ->assertViewHas('task', function ($passedTask) use ($task) {
            return $passedTask->id === $task->id;
        });
});

test('de task word geupdate', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();

    $task = Task::factory()->create([
        'user_id' => $user->id,
        'group_id' => $group->id,
        'naam' => 'de take',
        'content' => 'beschrijving',
        'prioriteit' => 0,
        'deadline' => '2026-01-01',
    ]);

    $this->actingAs($user);

    $data = [
        'naam' => 'de nieuwe take',
        'content' => 'nieuwe beschrijving',
        'prioriteit' => 2,
        'deadline' => '2027-05-05',
    ];

    $response = $this->put('/tasks/' . $task->id, $data);

    $response->assertRedirect(route('tickets.tasks', $group->id));

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'naam' => 'de nieuwe take',
        'content' => 'nieuwe beschrijving',
        'prioriteit' => 2,
        'deadline' => '2027-05-05',
    ]);
});

test('zet de task links of rechts', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();

    $task = Task::factory()->create([
        'user_id' => $user->id,
        'group_id' => $group->id,
        'status' => 0,
    ]);

    $this->actingAs($user);

    $data = [
        'status' => true,
    ];

    $response = $this->patch('/tasks/' . $task->id . '/status', $data);

    $response->assertRedirect(route('tickets.tasks', $group->id));

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'status' => 1,
    ]);
});

test('NUKE DE TASK RAHHH', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();

    $task = Task::factory()->create([
        'user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    $this->actingAs($user);

    $response = $this->delete('/tasks/' . $task->id);

    $response->assertRedirect(route('tickets.tasks', $group->id));

    $this->assertDatabaseMissing('tasks', [
        'id' => $task->id,
    ]);
});