<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('missions')->insert([
            [
                'structure_id' => 1,
                'reference' => json_encode(['ref1', 'ref2']),
                'titre' => 'Mission A',
                'description' => 'Description for Mission A',
                'lieu' => 'Location A',
                'statut' => 'active',
                'rapport' => 'Report A',
                'date_debut' => Carbon::now()->subDays(10),
                'date_fin' => Carbon::now()->addDays(10),
                'effectif' => 5,
                'conditions' => json_encode(['condition1', 'condition2']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'structure_id' => 2,
                'reference' => json_encode(['ref3', 'ref4']),
                'titre' => 'Mission B',
                'description' => 'Description for Mission B',
                'lieu' => 'Location B',
                'statut' => 'completed',
                'rapport' => 'Report B',
                'date_debut' => Carbon::now()->subDays(20),
                'date_fin' => Carbon::now()->subDays(5),
                'effectif' => 10,
                'conditions' => json_encode(['condition3', 'condition4']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // Add more seed data as needed
        ]);
    }
}
