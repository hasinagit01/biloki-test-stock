<?php

use App\Models\User;

it('redirige un visiteur non connecté vers la page de login', function () {
    $this->get('/admin/products')->assertRedirect('/login');
    $this->get('/admin/clients')->assertRedirect('/login');
    $this->get('/admin/stock')->assertRedirect('/login');
    $this->get('/dashboard')->assertRedirect('/login');
});

it('connecte un utilisateur avec des identifiants valides', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('rejette un mot de passe incorrect', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email'    => $user->email,
        'password' => 'mauvais-mot-de-passe',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});
