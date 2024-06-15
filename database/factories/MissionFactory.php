<?php

namespace Database\Factories;

use App\Models\Mission;
use App\Models\Structure;
use App\Models\CategorieMission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mission>
 */
class MissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        $possibleConditions = [
            'Transport',
            'Hébergement',
            'Restauration',
            'Matériels de travail',
            'Allocation',
            'Assurance'
        ];
        $selectedConditions = $this->faker->randomElements($possibleConditions, rand(1, count($possibleConditions)));
        $structureIds = Structure::all()->pluck('id')->toArray();
        $categorieMissionIds = CategorieMission::all()->pluck('id')->toArray();
        return [
            'structure_id' => $this->faker->randomElement($structureIds), // Crée une nouvelle structure si nécessaire
            'categorie_id' => $this->faker->randomElement($categorieMissionIds), // Crée une nouvelle catégorie si nécessaire
            'reference' => json_encode([
                'code' => $this->faker->regexify('[A-Za-z0-9]{10}'),
                'type' => $this->faker->word,
            ]),
            'description' => $this->faker->paragraph,
            'lieu' => $this->faker->city,
            'date_debut' => $this->faker->dateTimeBetween('now', '+1 month'),
            'date_fin' => $this->faker->optional()->dateTimeBetween('+1 month', '+1 year'),
            'effectif' => $this->faker->numberBetween(1, 100),
            'conditions' => json_encode($selectedConditions),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
