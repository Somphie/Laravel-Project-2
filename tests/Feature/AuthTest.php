<?php

use App\Models\User;

describe('login functies', function () {
    it('moet een 200 tonen als je op de login pagina bent', function () {
        $this->get(route('login'))
            ->assertOk()
            ->assertStatus(200);
    });
    
    it('moet in kunnen loggen met credentials', function () {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('groups.groups'));

        $this->assertAuthenticatedAs($user);
    });
});