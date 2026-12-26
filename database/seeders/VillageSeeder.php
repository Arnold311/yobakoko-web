<?php

namespace Database\Seeders;

use App\Models\Chefferie;
use App\Models\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $chefferies = Chefferie::pluck('id', 'nom');

        $villages = [
            ['nom' => 'Bandounga', 'chefferie' => 'BAKONG'],
            ['nom' => 'Baloua', 'chefferie' => 'BALOUA'],
            ['nom' => 'Babitchoua', 'chefferie' => 'BANGOULAP'],
            ['nom' => 'Bangoulap', 'chefferie' => 'BANGOULAP'],
            ['nom' => 'Banganté', 'chefferie' => 'BANGANGTE'],
            ['nom' => 'Bahouoc', 'chefferie' => 'BAHOUOC'],
            ['nom' => 'Bamena', 'chefferie' => null],
            ['nom' => 'Bachingou', 'chefferie' => null],
            ['nom' => 'Bangoua', 'chefferie' => null],
            ['nom' => 'Bangang-fokam', 'chefferie' => null],
            ['nom' => 'Bazou', 'chefferie' => 'BAZOU'],
            ['nom' => 'Bakong', 'chefferie' => 'BAKONG'],
            ['nom' => 'Balengou', 'chefferie' => null],
            ['nom' => 'Bamaha', 'chefferie' => 'BAMAHA'],
            ['nom' => 'Bagnoun', 'chefferie' => 'BAGNOUN'],
            ['nom' => 'Bassamba', 'chefferie' => null],
        ];

        foreach ($villages as $data) {
            Village::firstOrCreate(
                ['nom' => $data['nom']],
                ['chefferie_id' => $data['chefferie'] ? ($chefferies[$data['chefferie']] ?? null) : null]
            );
        }
    }
}
