<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'T. M.',      'email' => 't.m@techcorp.fr',       'phone' => '01 23 45 67 89', 'address' => '12 rue de la Paix, 75001 Paris'],
            ['name' => 'S. D.',      'email' => 's.d@startup.io',         'phone' => '06 11 22 33 44', 'address' => '5 avenue Victor Hugo, 69002 Lyon'],
            ['name' => 'A. B.',      'email' => null,                     'phone' => '04 56 78 90 12', 'address' => '8 boulevard Longchamp, 13001 Marseille'],
            ['name' => 'J. L.',      'email' => 'j.l@solutions.com',      'phone' => null,             'address' => '3 place du Capitole, 31000 Toulouse'],
            ['name' => 'M. P.',      'email' => 'm.p@digital.fr',         'phone' => '02 34 56 78 90', 'address' => null],
            ['name' => 'C. G.',      'email' => 'c.g@conseil.net',        'phone' => '05 67 89 01 23', 'address' => '22 quai des Chartrons, 33000 Bordeaux'],
            ['name' => 'F. R.',      'email' => 'f.r@innovation.fr',      'phone' => '03 78 90 12 34', 'address' => '7 rue de la République, 67000 Strasbourg'],
            ['name' => 'N. V.',      'email' => 'n.v@entreprise.com',     'phone' => '07 89 01 23 45', 'address' => '14 rue Nationale, 59000 Lille'],
        ];

        foreach ($clients as $data) {
            Client::create($data);
        }
    }
}
