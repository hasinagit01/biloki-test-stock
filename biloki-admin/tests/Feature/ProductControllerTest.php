<?php

use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('affiche la liste des produits', function () {
    Product::factory()->count(3)->create();

    $this->get(route('admin.products.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Admin/Products/Index')
            ->has('products.data', 3)
        );
});

it('filtre les produits par recherche', function () {
    Product::factory()->create(['name' => 'Ordinateur portable']);
    Product::factory()->create(['name' => 'Souris sans fil']);

    $this->get(route('admin.products.index', ['search' => 'Ordinateur']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('products.data', 1));
});

it('crée un produit avec des données valides', function () {
    $this->post(route('admin.products.store'), [
        'name'                => 'Clavier mécanique',
        'price'               => 89.90,
        'quantity'            => 10,
        'low_stock_threshold' => 3,
        'category'            => 'Périphériques',
        'description'         => '',
    ])
    ->assertRedirect(route('admin.products.index'))
    ->assertSessionHas('success');

    $this->assertDatabaseHas('products', ['name' => 'Clavier mécanique']);
});

it('refuse la création sans nom', function () {
    $this->post(route('admin.products.store'), [
        'name'                => '',
        'price'               => 50,
        'quantity'            => 5,
        'low_stock_threshold' => 2,
    ])->assertSessionHasErrors('name');
});

it('refuse la création avec un prix négatif', function () {
    $this->post(route('admin.products.store'), [
        'name'                => 'Produit test',
        'price'               => -10,
        'quantity'            => 5,
        'low_stock_threshold' => 2,
    ])->assertSessionHasErrors('price');
});

it('met à jour un produit existant', function () {
    $product = Product::factory()->create(['name' => 'Ancien nom']);

    $this->patch(route('admin.products.update', $product), [
        'name'                => 'Nouveau nom',
        'price'               => $product->price,
        'quantity'            => $product->quantity,
        'low_stock_threshold' => $product->low_stock_threshold,
    ])
    ->assertRedirect(route('admin.products.index'))
    ->assertSessionHas('success');

    expect($product->fresh()->name)->toBe('Nouveau nom');
});

it('supprime un produit en douceur (soft delete)', function () {
    $product = Product::factory()->create();

    $this->delete(route('admin.products.destroy', $product))
        ->assertRedirect(route('admin.products.index'))
        ->assertSessionHas('success');

    $this->assertSoftDeleted('products', ['id' => $product->id]);
});
