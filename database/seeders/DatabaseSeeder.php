<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@yobakoko.cm'],
            [
                'name' => 'Admin Yobakoko',
                'email' => 'admin@yobakoko.cm',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        $this->call([
            ChefferieSeeder::class,
            FamilleSeeder::class,
            ThemeSeeder::class,
            VillageSeeder::class,
            TerrainNdabSeeder::class,
            PdfNdabSeeder::class,
            ThemeNdabSeeder::class,
        ]);
    }
}
