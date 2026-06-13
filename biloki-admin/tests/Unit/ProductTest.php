<?php

use App\Models\Product;

it("retourne 'ok' quand le stock est au-dessus du seuil", function () {
    $product = new Product(['quantity' => 10, 'low_stock_threshold' => 5]);

    expect($product->stock_status)->toBe('ok');
});

it("retourne 'low' quand le stock est égal au seuil", function () {
    $product = new Product(['quantity' => 5, 'low_stock_threshold' => 5]);

    expect($product->stock_status)->toBe('low');
});

it("retourne 'low' quand le stock est en dessous du seuil mais positif", function () {
    $product = new Product(['quantity' => 2, 'low_stock_threshold' => 5]);

    expect($product->stock_status)->toBe('low');
});

it("retourne 'out' quand le stock est à zéro", function () {
    $product = new Product(['quantity' => 0, 'low_stock_threshold' => 5]);

    expect($product->stock_status)->toBe('out');
});
