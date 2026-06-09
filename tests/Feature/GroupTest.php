<?php

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('de groepen-pagina vereist authenticatie', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('de aanmaakpagina voor groepen vereist authenticatie', function () {
    $this->get(route('groups.create'))->assertRedirect(route('login'));
});

test('de bewerkpagina voor groepen vereist authenticatie', function () {
    $group = Group::factory()->create();
    $this->get(route('groups.edit', $group))->assertRedirect(route('login'));
});

test('een admin kan een groep aanmaken', function () {
    $user = User::factory()->create(['isAdmin' => true]);
    $this->actingAs($user);

    $this->post(route('groups.store'), [
        'name'        => 'Testgroep',
        'description' => 'Beschrijving',
        'deadline'    => '2027-09-23',
    ])->assertRedirect(route('groups.groups'));

    $this->assertDatabaseHas('groups', ['name' => 'Testgroep']);
});

test('een admin kan een groep bewerken', function () {
    $user  = User::factory()->create(['isAdmin' => true]);
    $group = Group::factory()->create(['name' => 'Oude naam']);

    $this->actingAs($user);

    $this->get(route('groups.edit', $group))->assertOk();

    $this->put(route('groups.update', $group), ['name' => 'Nieuwe naam'])
        ->assertRedirect(route('groups.groups'));

    $this->assertDatabaseHas('groups', ['id' => $group->id, 'name' => 'Nieuwe naam']);
});

test('een admin kan een groep verwijderen', function () {
    $user  = User::factory()->create(['isAdmin' => true]);
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->delete(route('groups.delete', $group))
        ->assertRedirect(route('groups.groups'));

    $this->assertDatabaseMissing('groups', ['id' => $group->id]);
});
