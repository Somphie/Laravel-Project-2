<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

it('moet een 200 tonen als je op de login pagina bent en niet ingelogd bent', function () {
    $response = $this->get(route('login'));
    $this->assertSame(200, $response->getStatusCode());
});

it('moet in kunnen loggen met credentials', function () {
    $user = User::factory()->create([]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('groups.groups'));

    $this->assertAuthenticatedAs($user);
});

it('moet niet inloggen als je verkeerde credentials gebruikt', function () {
    $user = User::factory()->create([]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password123',
    ])
    ->assertStatus(302);

    $this->assertGuest();
});
