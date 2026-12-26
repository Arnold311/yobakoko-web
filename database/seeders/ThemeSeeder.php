<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            ['nom' => 'Particularité humaine', 'numero_tableau' => 7, 'description' => 'Ndab liés aux traits et caractéristiques humaines'],
            ['nom' => 'Le sacré', 'numero_tableau' => 8, 'description' => 'Ndab liés au domaine sacré et spirituel'],
            ['nom' => 'La chefferie', 'numero_tableau' => 9, 'description' => 'Ndab liés à la chefferie et à la gouvernance traditionnelle'],
            ['nom' => 'Le mariage et la maternité', 'numero_tableau' => 10, 'description' => 'Ndab liés au mariage, à la maternité et aux relations familiales'],
            ['nom' => 'Les responsabilités', 'numero_tableau' => 11, 'description' => 'Ndab liés aux responsabilités et charges sociales'],
            ['nom' => 'Les qualités', 'numero_tableau' => 12, 'description' => 'Ndab liés aux qualités morales et vertus'],
            ['nom' => 'Les activités', 'numero_tableau' => 13, 'description' => 'Ndab liés aux activités professionnelles et économiques'],
            ['nom' => "L'agriculture", 'numero_tableau' => 14, 'description' => 'Ndab liés aux activités agricoles'],
            ['nom' => 'La maladie et la médecine', 'numero_tableau' => 15, 'description' => 'Ndab liés à la maladie, la guérison et la médecine traditionnelle'],
            ['nom' => 'La flore', 'numero_tableau' => 16, 'description' => 'Ndab liés aux plantes et à la végétation'],
            ['nom' => 'La faune', 'numero_tableau' => 17, 'description' => 'Ndab liés aux animaux'],
            ['nom' => 'La guerre', 'numero_tableau' => 18, 'description' => 'Ndab liés à la guerre et aux conflits'],
        ];

        foreach ($themes as $data) {
            Theme::firstOrCreate(
                ['nom' => $data['nom']],
                $data
            );
        }
    }
}
