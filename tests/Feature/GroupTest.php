<?php

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Http\Controllers\GroupController;
uses(RefreshDatabase::class);

test('test of bij de groups page kan komen', function () {
    $response = $this->get('/');

    $response->assertStatus(302);
});

test('test of bij de groups create page kan komen', function () {
    $response = $this->get('/group/create');

    $response->assertStatus(302);
});

test('test of bij de groups edit page kan komen', function () {
    $response = $this->get('/group/{id}/edit');

    $response->assertStatus(302);
});

test('kijkt of je een group kan maken', function () {
    $user = User::factory()->create([
        'isAdmin' => true,
    ]);

    $this->actingAs($user);

    $this->post(route('groups.store'), [
        'name' => 'hoi groep',
        'description' => 'welkom gng',
        'deadline' => '2027-09-23',
    ])->assertRedirect(route('groups.groups'));
});

test('kijkt of je een group kan aanpassen', function () {
    $user = User::factory()->create([
        'isAdmin' => true,
    ]);

    $this->actingAs($user);

    $group = Group::factory()->create([
        'name' => 'bla bla bla',
    ]);

    $getResponse = $this->get(route('groups.edit', $group));
    $getResponse->assertOk();

    $putResponse = $this->put(route('groups.update', $group), [
        'name' => 'blub blub',
    ]);

    $putResponse->assertRedirect();

    $this->assertDatabaseHas('groups', [
        'id' => $group->id,
        'name' => 'blub blub',
    ]);
});