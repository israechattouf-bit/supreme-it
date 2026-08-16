<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'titre' => 'Développement Web',
            'description' => 'Création de sites web modernes et performants.',
            'icone' => 'web.png',
        ]);

        Service::create([
            'titre' => 'Design UI/UX',
            'description' => 'Conception d’interfaces modernes et intuitives.',
            'icone' => 'design.png',
        ]);

        Service::create([
            'titre' => 'Développement d\'applications',
            'description' => 'Développement d’applications web et mobiles.',
            'icone' => 'app.png',
        ]);

        Service::create([
            'titre' => 'Conseil Informatique',
            'description' => 'Accompagnement et conseils pour vos projets IT.',
            'icone' => 'conseil.png',
        ]);

        Service::create([
            'titre' => 'Support Technique',
            'description' => 'Assistance et maintenance informatique.',
            'icone' => 'support.png',
        ]);
    }
}