<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Benevole>
 */
class BenevoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'numero' => $faker->optional()->numerify('##########'),
            'name' => $faker->optional()->name,
            'age' => $faker->optional()->numberBetween(18, 99),
            'tranche' => $faker->optional()->word,
            'lieu_naissance' => $faker->optional()->city,
             'date_naissance' => $this->faker->dateTimeBetween('-50 years', '-18 years'),
            'sexe' => $faker->optional()->randomElement(['Male', 'Female']),
            'nationnalite' => $faker->optional()->country,
            'contact' => $faker->numerify('##########'),
            'contact2' => $faker->optional()->numerify('##########'),
            'piece' => $faker->optional()->word,
            'autre_piece' => $faker->optional()->word,
            'num_piece' => $faker->optional()->numerify('##########'),
            'matrimoniale' => $faker->optional()->word,
            'sous_prefecture' => $faker->optional()->city,
            'departement' => $faker->optional()->city,
            'regions' => $faker->optional()->state,
            'district' => $faker->optional()->word,
            'handicap' => $faker->optional()->word,
            'type_district' => $faker->optional()->word,
            'scolarise' => $faker->optional()->boolean,
            'niveau_scolarise' => $faker->optional()->word,
            'preciser_niveau_scolarise' => $faker->optional()->word,
            'diplome' => $faker->optional()->word,
            'diplome_traite' => $faker->optional()->word,
            'preciser_diplome' => $faker->optional()->word,
            'situation_pro' => $faker->optional()->word,
            'preciser_situation' => $faker->optional()->word,
            'presonne_contacter' => $faker->optional()->name,
        ];
    }
}
