<?php

namespace Database\Factories;

use App\Models\Structure;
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
        $structures=[];
        foreach(Structure::all() as $structure){
            $structures[]=$structure;
        }
        return [
            'structure_id' => $this->faker->randomElement($structures),
            'titre' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'statut' => $this->faker->randomElement(['EN ATTENTE','ACCEPTEE', 'REFUSEE', 'EN COURS', 'TERMINEE']),
            'rapport' => $this->faker->sentence,
            'lieu' => $this->faker->address,
            'date_debut' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'date_fin' => $this->faker->dateTimeBetween('now', '+1 year'),
            'effectif' => $this->faker->numberBetween(1, 100),
            'reference' => $this->faker->words(3, true),
            'conditions' => [
                'condition1' => $this->faker->sentence,
                'condition2' => $this->faker->sentence,
            ],
        ];
    }
}
