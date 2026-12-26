<?php

namespace Database\Seeders;

use App\Models\Chefferie;
use App\Models\Famille;
use Illuminate\Database\Seeder;

class FamilleSeeder extends Seeder
{
    public function run(): void
    {
        $chefferies = Chefferie::pluck('id', 'nom');

        $familles = [
            // BAKONG - familles internes
            ['nom_mveu' => 'Mveu Toû Kôo', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAKONG', 'origine' => 'BAKONG'],
            ['nom_mveu' => 'Mveu Ntandjâ', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAKONG', 'origine' => 'BAKONG'],
            ['nom_mveu' => "Mveu Ntandjà'a", 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAKONG', 'origine' => 'BAKONG'],

            // BANGOULAP - familles internes
            ['nom_mveu' => 'Mveu NZOUAMI', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],
            ['nom_mveu' => 'Njâ MBAGNIA', 'quartier' => 'Mâ nfi', 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],
            ['nom_mveu' => 'Mveu NGOAHA', 'quartier' => "Lâ'nven", 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],
            ['nom_mveu' => 'Mveu NTANKOU', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],
            ['nom_mveu' => 'Mveu HÔ NZI', 'quartier' => 'Meneu', 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],
            ['nom_mveu' => 'Mveu NZÖ NKEU', 'quartier' => 'Boukeu', 'type_famille' => 'interne', 'residence' => 'BANGOULAP', 'origine' => 'BANGOULAP'],

            // BANGOULAP - familles intégrées
            ['nom_mveu' => "Mveu LOU'NZE", 'quartier' => 'Nzuidjong', 'type_famille' => 'integree', 'residence' => 'BANGOULAP', 'origine' => 'INCONNUE'],
            ['nom_mveu' => 'Mveu CHABOU', 'quartier' => 'Nzuidjong', 'type_famille' => 'integree', 'residence' => 'BANGOULAP', 'origine' => 'INCONNUE'],
            ['nom_mveu' => 'Ndjâ BAMEN', 'quartier' => 'Mvêu ngha', 'type_famille' => 'integree', 'residence' => 'BANGOULAP', 'origine' => 'BALOUA'],
            ['nom_mveu' => 'Mveu MBOÜNBA', 'quartier' => 'Famcwet', 'type_famille' => 'integree', 'residence' => 'BANGOULAP', 'origine' => 'BAZOU'],

            // BAHOUOC - familles internes
            ['nom_mveu' => "Mveu Hà'", 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAHOUOC', 'origine' => 'BAHOUOC'],
            ['nom_mveu' => 'Ndjâtat', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAHOUOC', 'origine' => 'BAHOUOC'],
            ['nom_mveu' => 'Mveu Nghâ nva', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAHOUOC', 'origine' => 'BAHOUOC'],
            ['nom_mveu' => "Mveu Nguet'tou", 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAHOUOC', 'origine' => 'BAHOUOC'],
            ['nom_mveu' => 'Mveu Tcheûmchù', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAHOUOC', 'origine' => 'BAHOUOC'],

            // BAMAHA - famille interne
            ['nom_mveu' => "Mveu Njà'Mak", 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAMAHA', 'origine' => 'BAMAHA'],

            // BAGNOUN - famille interne
            ['nom_mveu' => 'Mveu Ngnoun', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BAGNOUN', 'origine' => 'BAGNOUN'],

            // BANGANGTE - familles internes
            ['nom_mveu' => 'Mveu Ngâmi', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGANGTE', 'origine' => 'BANGANGTE'],
            ['nom_mveu' => 'Ndjâ Nzoua', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGANGTE', 'origine' => 'BANGANGTE'],
            ['nom_mveu' => 'Ndjâ Mbia', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGANGTE', 'origine' => 'BANGANGTE'],
            ['nom_mveu' => 'Menmanveu Ketcha & Mveun Tchou', 'quartier' => null, 'type_famille' => 'interne', 'residence' => 'BANGANGTE', 'origine' => 'BANGANGTE'],
        ];

        foreach ($familles as $data) {
            Famille::firstOrCreate(
                ['nom_mveu' => $data['nom_mveu']],
                [
                    'nom_mveu' => $data['nom_mveu'],
                    'quartier' => $data['quartier'],
                    'type_famille' => $data['type_famille'],
                    'chefferie_residence_id' => $chefferies[$data['residence']],
                    'chefferie_origine_id' => $chefferies[$data['origine']] ?? null,
                ]
            );
        }
    }
}
