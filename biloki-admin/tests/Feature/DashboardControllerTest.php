<?php

use App\Models\Client;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('affiche le dashboard avec les statistiques', function () {
    Product::factory()->count(4)->create();
    Client::factory()->count(2)->create();

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Dashboard')
            ->has('stats')
            ->has('recentMovements')
            ->has('alertProducts')
            ->where('stats.totalProducts', 4)
            ->where('stats.totalClients', 2)
        );
});

it('compte correctement les produits en rupture de stock', function () {
    Product::factory()->create(['quantity' => 0, 'low_stock_threshold' => 5]);
    Product::factory()->create(['quantity' => 0, 'low_stock_threshold' => 5]);
    Product::factory()->create(['quantity' => 10, 'low_stock_threshold' => 5]);

    $this->get(route('dashboard'))
        ->assertInertia(fn ($page) => $page
            ->where('stats.outOfStock', 2)
        );
});

it('compte correctement les produits en stock faible', function () {
    Product::factory()->create(['quantity' => 3, 'low_stock_threshold' => 5]);
    Product::factory()->create(['quantity' => 10, 'low_stock_threshold' => 5]);

    $this->get(route('dashboard'))
        ->assertInertia(fn ($page) => $page
            ->where('stats.lowStock', 1)
        );
});
