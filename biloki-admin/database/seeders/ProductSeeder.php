<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Ordinateur portable Dell XPS',    'category' => 'Informatique',   'price' => 1299.99, 'quantity' => 12,  'low_stock_threshold' => 5,  'description' => 'Laptop 15" Intel Core i7, 16 Go RAM, 512 Go SSD.'],
            ['name' => 'Écran Samsung 27"',               'category' => 'Informatique',   'price' => 349.00,  'quantity' => 8,   'low_stock_threshold' => 3,  'description' => 'Écran 4K UHD, 60Hz, HDMI + DisplayPort.'],
            ['name' => 'Clavier mécanique Logitech',      'category' => 'Périphériques',  'price' => 89.90,   'quantity' => 3,   'low_stock_threshold' => 5,  'description' => 'Switches Cherry MX Brown, rétroéclairé RGB.'],
            ['name' => 'Souris sans fil MX Master 3',     'category' => 'Périphériques',  'price' => 99.00,   'quantity' => 0,   'low_stock_threshold' => 4,  'description' => 'Souris ergonomique haute précision.'],
            ['name' => 'Casque audio Sony WH-1000XM5',   'category' => 'Audio',          'price' => 349.00,  'quantity' => 5,   'low_stock_threshold' => 3,  'description' => 'Casque à réduction de bruit active.'],
            ['name' => 'Webcam Logitech C920',            'category' => 'Périphériques',  'price' => 79.99,   'quantity' => 2,   'low_stock_threshold' => 4,  'description' => 'Full HD 1080p, microphone intégré.'],
            ['name' => 'Disque dur externe 2 To',         'category' => 'Stockage',       'price' => 69.90,   'quantity' => 20,  'low_stock_threshold' => 5,  'description' => 'USB 3.0, compatible Windows et macOS.'],
            ['name' => 'Clé USB 64 Go SanDisk',          'category' => 'Stockage',       'price' => 14.99,   'quantity' => 50,  'low_stock_threshold' => 10, 'description' => 'USB 3.1, vitesse de transfert 150 Mo/s.'],
            ['name' => 'Hub USB-C 7 ports',               'category' => 'Périphériques',  'price' => 39.90,   'quantity' => 1,   'low_stock_threshold' => 3,  'description' => 'Compatible MacBook et PC, 4K HDMI.'],
            ['name' => 'Chargeur USB-C 65W',             'category' => 'Accessoires',    'price' => 29.99,   'quantity' => 15,  'low_stock_threshold' => 5,  'description' => 'Charge rapide PD 3.0, câble inclus.'],
            ['name' => 'Tapis de souris XXL',             'category' => 'Accessoires',    'price' => 24.90,   'quantity' => 9,   'low_stock_threshold' => 4,  'description' => '900x400 mm, surface lisse optimisée.'],
            ['name' => 'Smartphone Samsung Galaxy S24',   'category' => 'Mobile',         'price' => 899.00,  'quantity' => 6,   'low_stock_threshold' => 3,  'description' => '256 Go, 6.2", Android 14.'],
            ['name' => 'Tablette iPad Air 11"',           'category' => 'Mobile',         'price' => 799.00,  'quantity' => 0,   'low_stock_threshold' => 2,  'description' => 'M2, Wi-Fi, 256 Go, Gris sidéral.'],
            ['name' => 'Imprimante laser HP LaserJet',    'category' => 'Bureautique',    'price' => 199.00,  'quantity' => 4,   'low_stock_threshold' => 2,  'description' => 'Recto-verso automatique, Wi-Fi, 30 ppm.'],
            ['name' => 'Onduleur APC 700VA',              'category' => 'Réseau',         'price' => 89.00,   'quantity' => 7,   'low_stock_threshold' => 3,  'description' => 'Protège contre les coupures et surtensions.'],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
