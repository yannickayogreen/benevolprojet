<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categorie>
 */
class CategorieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categoriesBenevoles = [
            'Accueil et orientation',
            'Support technique',
            'Événements et logistique',
            'Formation et enseignement',
            'Soutien administratif',
            'Collecte de fonds',
            'Communication et sensibilisation'
        ];
        return [
            'nom' => $this->faker->randomElement($categoriesBenevoles), // Génère un mot aléatoire
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
