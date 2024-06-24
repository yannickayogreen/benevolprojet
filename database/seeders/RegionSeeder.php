<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('regions')->insert([
            ['id' => 1, 'labelle' => 'Bafing'],
            ['id' => 2, 'labelle' => 'Bagoué' ],
            ['id' => 3, 'labelle' => 'Béré'],
            ['id' => 4, 'labelle' => 'Bounkani' ],
            ['id' => 5, 'labelle' => 'Folon' ],
            ['id' => 6, 'labelle' => 'Kabadougou' ],
            ['id' => 7, 'labelle' => 'Poro'],
            ['id' => 8, 'labelle' => 'Tchologo'],
            ['id' => 9, 'labelle' => 'Worodougou'],
            ['id' => 10, 'labelle' => 'Agnéby-Tiassa'],
            ['id' => 11, 'labelle' => 'Gbôklé'],
            ['id' => 12, 'labelle' => 'Gôh'],
            ['id' => 13, 'labelle' => 'Grands Ponts'],
            ['id' => 14, 'labelle' => 'La Mé'],
            ['id' => 15, 'labelle' => 'Lôh-Djiboua'],
            ['id' => 16, 'labelle' => 'Nawa'],
            ['id' => 17, 'labelle' => 'San-Pédro'],
            ['id' => 18, 'labelle' => 'Sud-Comoé'],
            ['id' => 19, 'labelle' => 'Cavaly'],
            ['id' => 20, 'labelle' => 'Guémon'],
            ['id' => 21, 'labelle' => 'Tonkpi'],
            ['id' => 22, 'labelle' => 'Gontougou'],
            ['id' => 23, 'labelle' => 'Iffou'],
            ['id' => 24, 'labelle' => 'Indénié-Djablin'],
            ['id' => 25, 'labelle' => 'Gbêkê'],
            ['id' => 26, 'labelle' => 'Bélier'],
            ['id' => 27, 'labelle' => 'Yamoussoukro'],
            ['id' => 28, 'labelle' => 'Haut-Sassandra'],
            ['id' => 29, 'labelle' => 'Marahoué'],
            ['id' => 30, 'labelle' => 'Hambol'],
            ['id' => 31, 'labelle' => 'Moronou'],
            ['id' => 32, 'labelle' => "N'Zi"],
            ['id' => 33, 'labelle' => 'Abidjan'],
        ]);


    }
}
