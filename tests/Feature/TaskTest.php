<?php

use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('de taken-pagina vereist authenticatie', function () {
    $group = Group::factory()->create();
    $this->get(route('tickets.tasks', $group))->assertRedirect(route('login'));
});

test('de taken-pagina laadt voor een ingelogde gebruiker', function () {
    $user  = User::factory()->create();
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->get(route('tickets.tasks', $group))
        ->assertOk()
        ->assertViewIs('tickets.tasks');
});

test('de aanmaakpagina laadt de juiste view en groep', function () {
    $user  = User::factory()->create();
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->get(route('tickets.form', $group))
        ->assertOk()
        ->assertViewIs('tickets.form')
        ->assertViewHas('group', fn ($g) => $g->id === $group->id);
});

test('een admin kan een taak aanmaken en wordt doorgestuurd', function () {
    $user  = User::factory()->create(['isAdmin' => true]);
    $group = Group::factory()->create();

    $this->actingAs($user);

    $this->post(route('tickets.store', $group), [
        'naam'      => 'Nieuwe taak',
        'content'   => 'Beschrijving',
        'prioriteit'=> 1,
        'deadline'  => '2026-12-31',
        'group_id'  => $group->id,
        'user'      => $user->id,
    ])->assertRedirect(route('tickets.tasks', $group));

    $this->assertDatabaseHas('tasks', [
        'naam'     => 'Nieuwe taak',
        'group_id' => $group->id,
        'user_id'  => $user->id,
        'status'   => 0,
    ]);
});

test('de bewerkpagina toont de juiste taak', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('tasks.edit', $task))
        ->assertOk()
        ->assertViewIs('tickets.editForm')
        ->assertViewHas('task', fn ($t) => $t->id === $task->id);
});

test('een taak kan worden bijgewerkt', function () {
    $user  = User::factory()->create();
    $group = Group::factory()->create();
    $task  = Task::factory()->create(['user_id' => $user->id, 'group_id' => $group->id]);

    $this->actingAs($user)
        ->put(route('tasks.update', $task), [
            'naam'      => 'Bijgewerkte taak',
            'content'   => 'Nieuwe beschrijving',
            'prioriteit'=> 2,
            'deadline'  => '2027-05-05',
        ])->assertRedirect(route('tickets.tasks', $group));

    $this->assertDatabaseHas('tasks', [
        'id'         => $task->id,
        'naam'       => 'Bijgewerkte taak',
        'prioriteit' => 2,
    ]);
});

test('de status van een taak kan worden gewijzigd', function () {
    $user  = User::factory()->create();
    $group = Group::factory()->create();
    $task  = Task::factory()->create(['user_id' => $user->id, 'group_id' => $group->id, 'status' => 0]);

    $this->actingAs($user)
        ->patch(route('tasks.updateStatus', $task), ['status' => true])
        ->assertRedirect(route('tickets.tasks', $group));

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 1]);
});

test('een taak kan worden verwijderd', function () {
    $user  = User::factory()->create();
    $group = Group::factory()->create();
    $task  = Task::factory()->create(['user_id' => $user->id, 'group_id' => $group->id]);

    $this->actingAs($user)
        ->delete(route('tasks.delete', $task))
        ->assertRedirect(route('tickets.tasks', $group));

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});
