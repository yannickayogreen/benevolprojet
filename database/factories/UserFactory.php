<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $competencesBenevoles = [
            'Gestion de projet',
            'Communication',
            'Travail en équipe',
            'Organisation d\'événements',
            'Sens de l\'initiative',
            'Connaissances informatiques',
            'Compétences en enseignement'
        ];
        $selectedCompetencesBenevoles = $this->faker->randomElements($competencesBenevoles, rand(1, count($competencesBenevoles)));
        $role_id = Role::where('nom','Benevole')->first();
        $categorieIds = Categorie::all()->pluck('id')->toArray();
        return [
            'role_id' => $role_id->id,
            'categorie_id' => $this->faker->randomElement($categorieIds),
            'nom' => $this->faker->lastName,
            'prenoms' => $this->faker->firstName,
            'date_naissance' => $this->faker->dateTimeBetween('-50 years', '-18 years'),
            'lieu_naissance' => $this->faker->city,
            'sexe' => $this->faker->randomElement(['M', 'F']),
            'nationnalite' => $this->faker->boolean,
            'contact' => $this->faker->phoneNumber,
            'contact2' => $this->faker->optional()->phoneNumber,
            'piece' => $this->faker->randomElement(['CNI', 'Attestation', 'Extrait']),
            'num_piece' => $this->faker->unique()->regexify('[A-Za-z0-9]{10}'),
            'lieu_residence' => $this->faker->address,
            'handicap' => $this->faker->boolean,
            'scolarise' => $this->faker->boolean(true),
            'diplome' => $this->faker->optional()->randomElement(['CEPE', 'CAP/CQP', 'BP/BEP', 'BEPC']),
            'situation_pro' => $this->faker->optional()->jobTitle,
            'situation_acad' => $this->faker->optional()->word,
            'langue' => $this->faker->randomElement(['Français', 'Anglais']),
            'disponibilite' => $this->faker->optional()->word,
            'competences' => $selectedCompetencesBenevoles,
            'old_benevole' => $this->faker->boolean(false),
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => $this->faker->optional()->dateTime,
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
