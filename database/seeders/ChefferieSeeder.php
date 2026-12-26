<?php

namespace Database\Seeders;

use App\Models\Chefferie;
use Illuminate\Database\Seeder;

class ChefferieSeeder extends Seeder
{
    public function run(): void
    {
        $chefferies = [
            ['nom' => 'BAKONG', 'departement' => 'Ndé', 'arrondissement' => 'Bazou'],
            ['nom' => 'BANGOULAP', 'departement' => 'Ndé', 'arrondissement' => 'Bangou'],
            ['nom' => 'BAGNOUN', 'departement' => 'Ndé', 'arrondissement' => 'Bazou'],
            ['nom' => 'BAHOUOC', 'departement' => 'Ndé', 'arrondissement' => 'Bazou'],
            ['nom' => 'BAMAHA', 'departement' => 'Ndé', 'arrondissement' => 'Bazou'],
            ['nom' => 'BANGANGTE', 'departement' => 'Ndé', 'arrondissement' => 'Bangangté'],
            ['nom' => 'BAZOU', 'departement' => 'Ndé', 'arrondissement' => 'Bazou'],
            ['nom' => 'BALOUA', 'departement' => 'Ndé', 'arrondissement' => 'Tonga'],
            ['nom' => 'INCONNUE', 'departement' => 'Ndé', 'arrondissement' => null],
        ];

        foreach ($chefferies as $data) {
            Chefferie::firstOrCreate(['nom' => $data['nom']], $data);
        }
    }
}
