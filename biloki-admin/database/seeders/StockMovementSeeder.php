<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $user    = User::first();
        $products = Product::all();

        $movements = [
            ['product' => 'Ordinateur portable Dell XPS',  'type' => 'in',  'quantity' => 20, 'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Ordinateur portable Dell XPS',  'type' => 'out', 'quantity' => 8,  'reason' => 'Commande client #001'],
            ['product' => 'Écran Samsung 27"',              'type' => 'in',  'quantity' => 10, 'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Écran Samsung 27"',              'type' => 'out', 'quantity' => 2,  'reason' => 'Commande client #002'],
            ['product' => 'Clavier mécanique Logitech',    'type' => 'in',  'quantity' => 10, 'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Clavier mécanique Logitech',    'type' => 'out', 'quantity' => 7,  'reason' => 'Vente en lot'],
            ['product' => 'Souris sans fil MX Master 3',   'type' => 'in',  'quantity' => 8,  'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Souris sans fil MX Master 3',   'type' => 'out', 'quantity' => 8,  'reason' => 'Commandes diverses'],
            ['product' => 'Disque dur externe 2 To',       'type' => 'in',  'quantity' => 25, 'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Disque dur externe 2 To',       'type' => 'out', 'quantity' => 5,  'reason' => 'Commande client #003'],
            ['product' => 'Clé USB 64 Go SanDisk',        'type' => 'in',  'quantity' => 60, 'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Clé USB 64 Go SanDisk',        'type' => 'out', 'quantity' => 10, 'reason' => 'Distribution interne'],
            ['product' => 'Casque audio Sony WH-1000XM5', 'type' => 'in',  'quantity' => 8,  'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Casque audio Sony WH-1000XM5', 'type' => 'out', 'quantity' => 3,  'reason' => 'Commande client #004'],
            ['product' => 'Webcam Logitech C920',          'type' => 'in',  'quantity' => 6,  'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Webcam Logitech C920',          'type' => 'out', 'quantity' => 4,  'reason' => 'Équipement télétravail'],
            ['product' => 'Hub USB-C 7 ports',             'type' => 'in',  'quantity' => 5,  'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Hub USB-C 7 ports',             'type' => 'out', 'quantity' => 4,  'reason' => 'Commandes diverses'],
            ['product' => 'Tablette iPad Air 11"',         'type' => 'in',  'quantity' => 4,  'reason' => 'Réapprovisionnement initial'],
            ['product' => 'Tablette iPad Air 11"',         'type' => 'out', 'quantity' => 4,  'reason' => 'Commande client #005'],
        ];

        foreach ($movements as $mv) {
            $product = $products->firstWhere('name', $mv['product']);
            if (!$product) continue;

            StockMovement::create([
                'product_id' => $product->id,
                'user_id'    => $user->id,
                'type'       => $mv['type'],
                'quantity'   => $mv['quantity'],
                'reason'     => $mv['reason'],
            ]);
        }
    }
}
