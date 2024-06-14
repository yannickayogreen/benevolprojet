<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CategorieMission>
 */
class CategorieMissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categoriesMissionsBenevoles = [
            'Aide aux personnes âgées',
            'Enseignement et tutorat',
            'Conservation de l\'environnement',
            'Organisation d\'événements',
            'Soutien aux réfugiés et migrants',
            'Collecte de fonds et sensibilisation',
            'Soutien administratif et gestion'
        ];
        return [
            'nom' => $this->faker->unique()->randomElement($categoriesMissionsBenevoles), // Génère un mot aléatoire
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
