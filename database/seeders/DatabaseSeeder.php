<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\CategorieMission;
use App\Models\Role;
use App\Models\Structure;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Categorie::factory(7)->create();
        CategorieMission::factory(7)->create();
        Structure::factory(15)->create()->each(function($structure){
            $responsableRole = Role::where('nom', 'Responsable')->first();
            User::factory()->create([
                    'roleId' => $responsableRole->id,
                    'structureId' => Role::where('nom', 'Responsable')->first()->id,
                ]);
        });
        User::factory(100)->create();
        User::factory()->create([
            'nom'=>'admin_OSCN',
            'roleId' => Role::where('nom', 'OSCN_administrateur')->first()->id,
            'email' => 'testadminoscn@example.com',
        ]);
        User::factory()->create([
            'nom'=>'struct_OSCN',
            'roleId' => Role::where('nom', 'OSCN_structure')->first()->id,
            'email' => 'teststructoscn@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Ministère Sectoriel',
            'roleId' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur1@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Partenaires',
            'roleId' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur2@example.com',
        ]);
        User::factory()->create([
            'nom'=>'COCAN',
            'roleId' => Role::where('nom', 'Enroleur')->first()->id,
            'email' => 'testenroleur3@example.com',
        ]);
        User::factory()->create([
            'nom'=>'Ministre',
            'roleId' => Role::where('nom', 'Ministre')->first()->id,
            'email' => 'testministre@example.com',
        ]);
    }
}
