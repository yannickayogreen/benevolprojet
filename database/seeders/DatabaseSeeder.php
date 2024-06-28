<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\CategorieMission;
use App\Models\Mission;
use App\Models\Role;
use App\Models\Structure;
use App\Models\User;
use App\Models\Benevole;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Structure::factory(15)->create()->each(function($structure){
            $responsableRole = Role::where('nom', 'Responsable')->first();
            User::factory()->create([
                    'role_id' => $responsableRole->id,
                    'email' => 'userstructure'.$structure->id.'@example.com',
                    'structure_id' => $structure->id,
                ]);
        });
        //$this->call(MissionsTableSeeder::class);
        Benevole::factory(100)->create();

        User::factory(30)->create();
        User::factory()->create([
            'nom'=>'admin_OSCN',
            'role_id' => Role::where('nom', 'OSCN_administrateur')->first()->id,
            'email' => 'test1adminoscn@example.com',
        ]);
        User::factory()->create([
            'nom'=>'struct_OSCN',
            'role_id' => Role::where('nom', 'OSCN_structure')->first()->id,
            'email' => 'teststructoscn1@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Ministère Sectoriel',
            'role_id' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur1@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Partenaires',
            'role_id' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur2@example.com',
        ]);
        User::factory()->create([
            'nom'=>'COCAN',
            'role_id' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur3@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Ministre',
            'role_id' => Role::where('nom', 'Ministre')->first()->id,
            'email' => 'testministre@example.com',
        ]);
         Mission::factory(20)->create()->each(function($mission){
             $categories=Categorie::inRandomOrder()->take(rand(1,6))->pluck('id')->toArray();
            foreach($categories as $categorie){
               $mission->categories()->attach($categorie);
             }
         });
    }
}
