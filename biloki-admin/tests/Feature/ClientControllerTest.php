<?php

use App\Models\Client;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('affiche la liste des clients', function () {
    Client::factory()->count(3)->create();

    $this->get(route('admin.clients.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Clients/Index')
            ->has('clients.data', 3)
        );
});

it('crée un client avec un nom valide', function () {
    $this->post(route('admin.clients.store'), [
        'name'    => 'J. D.',
        'email'   => 'j.d@exemple.fr',
        'phone'   => '06 12 34 56 78',
        'address' => '1 rue de la Paix, Paris',
    ])
    ->assertRedirect(route('admin.clients.index'))
    ->assertSessionHas('success');

    $this->assertDatabaseHas('clients', ['name' => 'J. D.']);
});

it('crée un client sans email ni téléphone (champs optionnels)', function () {
    $this->post(route('admin.clients.store'), [
        'name' => 'M. T.',
    ])
    ->assertRedirect(route('admin.clients.index'))
    ->assertSessionHas('success');
});

it('refuse la création sans nom', function () {
    $this->post(route('admin.clients.store'), [
        'name'  => '',
        'email' => 'test@test.fr',
    ])->assertSessionHasErrors('name');
});

it('refuse un email invalide', function () {
    $this->post(route('admin.clients.store'), [
        'name'  => 'Client test',
        'email' => 'pas-un-email',
    ])->assertSessionHasErrors('email');
});

it('met à jour un client existant', function () {
    $client = Client::factory()->create(['name' => 'Ancien nom']);

    $this->patch(route('admin.clients.update', $client), [
        'name' => 'Nouveau nom',
    ])
    ->assertRedirect(route('admin.clients.index'))
    ->assertSessionHas('success');

    expect($client->fresh()->name)->toBe('Nouveau nom');
});

it('supprime un client en douceur (soft delete)', function () {
    $client = Client::factory()->create();

    $this->delete(route('admin.clients.destroy', $client))
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    $this->assertSoftDeleted('clients', ['id' => $client->id]);
});
