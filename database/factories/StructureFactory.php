<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Structure>
 */
class StructureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->company,
            'domaine' => $this->faker->word,
            'num_enregistrement' => $this->faker->unique()->regexify('[A-Za-z0-9]{10}'),
            'contacts' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'password' => bcrypt('password'), // ou vous pouvez utiliser Hash::make('password')
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
