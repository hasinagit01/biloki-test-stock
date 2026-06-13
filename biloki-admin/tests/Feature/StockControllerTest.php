<?php

use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('enregistre une entrée de stock et met à jour la quantité', function () {
    $product = Product::factory()->create(['quantity' => 5]);

    $this->post(route('admin.stock.store'), [
        'product_id' => $product->id,
        'type'       => 'in',
        'quantity'   => 10,
        'reason'     => 'Réapprovisionnement',
    ])
    ->assertRedirect(route('admin.stock.index'))
    ->assertSessionHas('success');

    expect($product->fresh()->quantity)->toBe(15);
});

it('enregistre une sortie de stock et met à jour la quantité', function () {
    $product = Product::factory()->create(['quantity' => 20]);

    $this->post(route('admin.stock.store'), [
        'product_id' => $product->id,
        'type'       => 'out',
        'quantity'   => 8,
        'reason'     => 'Vente client',
    ]);

    expect($product->fresh()->quantity)->toBe(12);
});

it('refuse une sortie si la quantité demandée dépasse le stock disponible', function () {
    $product = Product::factory()->create(['quantity' => 3]);

    $this->post(route('admin.stock.store'), [
        'product_id' => $product->id,
        'type'       => 'out',
        'quantity'   => 10,
        'reason'     => 'Test',
    ])->assertSessionHas('error');

    expect($product->fresh()->quantity)->toBe(3);
});

it('refuse un mouvement sans product_id', function () {
    $this->post(route('admin.stock.store'), [
        'product_id' => '',
        'type'       => 'in',
        'quantity'   => 5,
    ])->assertSessionHasErrors('product_id');
});

it('refuse un mouvement avec une quantité inférieure à 1', function () {
    $product = Product::factory()->create(['quantity' => 10]);

    $this->post(route('admin.stock.store'), [
        'product_id' => $product->id,
        'type'       => 'in',
        'quantity'   => 0,
    ])->assertSessionHasErrors('quantity');
});
