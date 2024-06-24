<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $villes = [
            ['id' => 1, 'labelle' => 'Abobo', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 2, 'labelle' => 'Adjamé', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 3, 'labelle' => 'Anyama', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 4, 'labelle' => 'Attécoubé', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 5, 'labelle' => 'Bingerville', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 6, 'labelle' => 'Cocody', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 7, 'labelle' => 'Koumassi', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 8, 'labelle' => 'Marcory', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 9, 'labelle' => 'Plateau', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 10, 'labelle' => 'Port-Bouët', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 11, 'labelle' => 'Songon', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 12, 'labelle' => 'Treichville', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 13, 'labelle' => 'Yopougon', 'region_id' => 33, 'created_at' => '2024-03-09 04:50:33', 'updated_at' => '2024-03-09 04:50:33'],
            ['id' => 14, 'labelle' => 'Attiégouakro', 'region_id' => 27, 'created_at' => '2024-03-09 04:51:53', 'updated_at' => '2024-03-09 04:51:53'],
            ['id' => 15, 'labelle' => 'Yamoussoukro', 'region_id' => 27, 'created_at' => '2024-03-09 04:51:53', 'updated_at' => '2024-03-09 04:51:53'],
            ['id' => 16, 'labelle' => 'Koro', 'region_id' => 1, 'created_at' => '2024-03-09 04:53:20', 'updated_at' => '2024-03-09 04:53:20'],
            ['id' => 17, 'labelle' => 'Ouaninou', 'region_id' => 1, 'created_at' => '2024-03-09 04:53:20', 'updated_at' => '2024-03-09 04:53:20'],
            ['id' => 18, 'labelle' => 'Touba', 'region_id' => 1, 'created_at' => '2024-03-09 04:53:20', 'updated_at' => '2024-03-09 04:53:20'],
            ['id' => 19, 'labelle' => 'Boundiali', 'region_id' => 2, 'created_at' => '2024-03-09 04:54:07', 'updated_at' => '2024-03-09 04:54:07'],
            ['id' => 20, 'labelle' => 'Kouto', 'region_id' => 2, 'created_at' => '2024-03-09 04:54:07', 'updated_at' => '2024-03-09 04:54:07'],
            ['id' => 21, 'labelle' => 'Tengréla', 'region_id' => 2, 'created_at' => '2024-03-09 04:54:07', 'updated_at' => '2024-03-09 04:54:07'],
            ['id' => 22, 'labelle' => 'Dianra', 'region_id' => 3, 'created_at' => '2024-03-09 04:55:14', 'updated_at' => '2024-03-09 04:55:14'],
            ['id' => 23, 'labelle' => 'Kounahiri', 'region_id' => 3, 'created_at' => '2024-03-09 04:55:14', 'updated_at' => '2024-03-09 04:55:14'],
            ['id' => 24, 'labelle' => 'Mankono', 'region_id' => 3, 'created_at' => '2024-03-09 04:55:14', 'updated_at' => '2024-03-09 04:55:14'],
            ['id' => 25, 'labelle' => 'Bouna', 'region_id' => 4, 'created_at' => '2024-03-09 04:56:06', 'updated_at' => '2024-03-09 04:56:06'],
            ['id' => 26, 'labelle' => 'Doropo', 'region_id' => 4, 'created_at' => '2024-03-09 04:56:06', 'updated_at' => '2024-03-09 04:56:06'],
            ['id' => 27, 'labelle' => 'Nassian', 'region_id' => 4, 'created_at' => '2024-03-09 04:56:06', 'updated_at' => '2024-03-09 04:56:06'],
            ['id' => 28, 'labelle' => 'Téhini', 'region_id' => 4, 'created_at' => '2024-03-09 04:56:06', 'updated_at' => '2024-03-09 04:56:06'],
            ['id' => 29, 'labelle' => 'Kaniasso', 'region_id' => 5, 'created_at' => '2024-03-09 04:56:48', 'updated_at' => '2024-03-09 04:56:48'],
            ['id' => 30, 'labelle' => 'Minignan', 'region_id' => 5, 'created_at' => '2024-03-09 04:56:48', 'updated_at' => '2024-03-09 04:56:48'],
            ['id' => 31, 'labelle' => 'Gbéléban', 'region_id' => 6, 'created_at' => '2024-03-09 04:58:23', 'updated_at' => '2024-03-09 04:58:23'],
            ['id' => 32, 'labelle' => 'Madinani', 'region_id' => 6, 'created_at' => '2024-03-09 04:58:23', 'updated_at' => '2024-03-09 04:58:23'],
            ['id' => 33, 'labelle' => 'Odiénné', 'region_id' => 6, 'created_at' => '2024-03-09 04:58:23', 'updated_at' => '2024-03-09 04:58:23'],
            ['id' => 34, 'labelle' => 'Samatiguila', 'region_id' => 6, 'created_at' => '2024-03-09 04:58:23', 'updated_at' => '2024-03-09 04:58:23'],
            ['id' => 35, 'labelle' => 'Séguélon', 'region_id' => 6, 'created_at' => '2024-03-09 04:58:23', 'updated_at' => '2024-03-09 04:58:23'],
            ['id' => 36, 'labelle' => 'Dikodougou', 'region_id' => 7, 'created_at' => '2024-03-09 04:59:46', 'updated_at' => '2024-03-09 04:59:46'],
            ['id' => 37, 'labelle' => 'Korhogo', 'region_id' => 7, 'created_at' => '2024-03-09 04:59:46', 'updated_at' => '2024-03-09 04:59:46'],
            ['id' => 38, 'labelle' => 'M Bengué', 'region_id' => 7, 'created_at' => '2024-03-09 04:59:46', 'updated_at' => '2024-03-09 04:59:46'],
            ['id' => 39,'labelle' => 'Sinématiali','axe_id' => 7,'region_id' => 7,'created_at' => '2024-03-09 04:59:46','updated_at' => '2024-03-09 04:59:46'],
            [
                'id' => 40,
                'labelle' => 'Ferkessédougou',

                'region_id' => 8,
                'created_at' => '2024-03-09 05:00:54',
                'updated_at' => '2024-03-09 05:00:54'
            ],
            [
                'id' => 41,
                'labelle' => 'Kong',

                'region_id' => 8,
                'created_at' => '2024-03-09 05:00:54',
                'updated_at' => '2024-03-09 05:00:54'
            ],
            [
                'id' => 42,
                'labelle' => 'Ouangolodougou',

                'region_id' => 8,
                'created_at' => '2024-03-09 05:00:54',
                'updated_at' => '2024-03-09 05:00:54'
            ],
            [
                'id' => 43,
                'labelle' => 'Kani',

                'region_id' => 9,
                'created_at' => '2024-03-09 05:01:21',
                'updated_at' => '2024-03-09 05:01:21'
            ],
            [
                'id' => 44,
                'labelle' => 'Séguéla',

                'region_id' => 9,
                'created_at' => '2024-03-09 05:01:21',
                'updated_at' => '2024-03-09 05:01:21'
            ],
            [
                'id' => 45,
                'labelle' => 'Agboville',

                'region_id' => 10,
                'created_at' => '2024-03-09 05:08:49',
                'updated_at' => '2024-03-09 05:08:49'
            ],
            ['id' => 46, 'labelle' => 'Sikensi', 'region_id' => 10, 'created_at' => '2024-03-09 05:08:49', 'updated_at' => '2024-03-09 05:08:49'],
            ['id' => 47, 'labelle' => 'Taabo', 'region_id' => 10, 'created_at' => '2024-03-09 05:08:49', 'updated_at' => '2024-03-09 05:08:49'],
            ['id' => 48, 'labelle' => 'Tiassalé', 'region_id' => 10, 'created_at' => '2024-03-09 05:08:49', 'updated_at' => '2024-03-09 05:08:49'],
            ['id' => 49, 'labelle' => 'Fresco', 'region_id' => 11, 'created_at' => '2024-03-09 05:10:14', 'updated_at' => '2024-03-09 05:10:14'],
            ['id' => 50, 'labelle' => 'Sassandra', 'region_id' => 11, 'created_at' => '2024-03-09 05:10:14', 'updated_at' => '2024-03-09 05:10:14'],
            [
                'id' => 51,
                'labelle' => 'Gagnoa',

                'region_id' => 12,
                'created_at' => '2024-03-09 05:10:49',
                'updated_at' => '2024-03-09 05:10:49'
            ],
            [
                'id' => 52,
                'labelle' => 'Oumé',

                'region_id' => 12,
                'created_at' => '2024-03-09 05:10:49',
                'updated_at' => '2024-03-09 05:10:49'
            ],
            [
                'id' => 53,
                'labelle' => 'Dabou',

                'region_id' => 13,
                'created_at' => '2024-03-09 05:12:31',
                'updated_at' => '2024-03-09 05:12:31'
            ],
            [
                'id' => 54,
                'labelle' => 'Grand-Lahou',

                'region_id' => 13,
                'created_at' => '2024-03-09 05:12:31',
                'updated_at' => '2024-03-09 05:12:31'
            ],
            [
                'id' => 55,
                'labelle' => 'Jacqueville',
                'region_id' => 13,
                'created_at' => '2024-03-09 05:12:31',
                'updated_at' => '2024-03-09 05:12:31'
            ],
            [
                'id' => 56,
                'labelle' => 'Adzopé',

                'region_id' => 14,
                'created_at' => '2024-03-09 05:14:15',
                'updated_at' => '2024-03-09 05:14:15'
            ],
            [
                'id' => 57,
                'labelle' => 'Grand-Akoupé',

                'region_id' => 14,
                'created_at' => '2024-03-09 05:14:15',
                'updated_at' => '2024-03-09 05:14:15'
            ],
            [
                'id' => 58,
                'labelle' => 'Alélpé',

                'region_id' => 14,
                'created_at' => '2024-03-09 05:14:15',
                'updated_at' => '2024-03-09 05:14:15'
            ],
            [
                'id' => 59,
                'labelle' => 'Yakassé-Attobrou',

                'region_id' => 14,
                'created_at' => '2024-03-09 05:14:15',
                'updated_at' => '2024-03-09 05:14:15'
            ],
            [
                'id' => 60,
                'labelle' => 'Divo',

                'region_id' => 15,
                'created_at' => '2024-03-09 05:15:12',
                'updated_at' => '2024-03-09 05:15:12'
            ],
            [
                'id' => 61,
                'labelle' => 'Guitry',

                'region_id' => 15,
                'created_at' => '2024-03-09 05:15:12',
                'updated_at' => '2024-03-09 05:15:12'
            ],
            [
                'id' => 62,
                'labelle' => 'Lakota',

                'region_id' => 15,
                'created_at' => '2024-03-09 05:15:12',
                'updated_at' => '2024-03-09 05:15:12'
            ],
            [
                'id' => 63,
                'labelle' => 'Buyo',

                'region_id' => 16,
                'created_at' => '2024-03-09 05:41:53',
                'updated_at' => '2024-03-09 05:41:53'
            ],
            [
                'id' => 64,
                'labelle' => 'Guéyoo',

                'region_id' => 16,
                'created_at' => '2024-03-09 05:41:53',
                'updated_at' => '2024-03-09 05:41:53'
            ],
            [
                'id' => 65,
                'labelle' => 'Méagui',

                'region_id' => 16,
                'created_at' => '2024-03-09 05:41:53',
                'updated_at' => '2024-03-09 05:41:53'
            ],
            [
                'id' => 66,
                'labelle' => 'Soubré',

                'region_id' => 16,
                'created_at' => '2024-03-09 05:41:53',
                'updated_at' => '2024-03-09 05:41:53'
            ],
            [
                'id' => 67,
                'labelle' => 'San-Pédro',

                'region_id' => 17,
                'created_at' => '2024-03-09 05:42:44',
                'updated_at' => '2024-03-09 05:42:44'
            ],
            [
                'id' => 68,
                'labelle' => 'Tabou',

                'region_id' => 17,
                'created_at' => '2024-03-09 05:42:44',
                'updated_at' => '2024-03-09 05:42:44'
            ],
            [
                'id' => 69,
                'labelle' => 'Aboisso',

                'region_id' => 18,
                'created_at' => '2024-03-09 05:44:12',
                'updated_at' => '2024-03-09 05:44:12'
            ],
            [
                'id' => 70,
                'labelle' => 'Adiaké',

                'region_id' => 18,
                'created_at' => '2024-03-09 05:44:12',
                'updated_at' => '2024-03-09 05:44:12'
            ],
            [
                "id" => 71,
                "labelle" => "Grand-Bassam",
                "region_id" => 18,
                "created_at" => Carbon::parse('2024-03-09 05:44:12'),
                "updated_at" => Carbon::parse('2024-03-09 05:44:12')
            ],
            [
                "id" => 72,
                "labelle" => "Tiapoum",
                "region_id" => 18,
                "created_at" => Carbon::parse('2024-03-09 05:44:12'),
                "updated_at" => Carbon::parse('2024-03-09 05:44:12')
            ],
            ["id" => 73, "labelle" => "Bloléquin", "region_id" => 19, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 74, "labelle" => "Guiglo", "region_id" => 19, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 75, "labelle" => "Taï", "region_id" => 19, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 76, "labelle" => "Toulepleu", "region_id" => 19, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 77, "labelle" => "Bangolo", "region_id" => 20, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 78, "labelle" => "Duékoué", "region_id" => 20, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 79, "labelle" => "Facobly", "region_id" => 20, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 80, "labelle" => "Kouibly", "region_id" => 20, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 81, "labelle" => "Biankouma", "region_id" => 21, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 82, "labelle" => "Danané", "region_id" => 21, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 83, "labelle" => "Man", "region_id" => 21, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 84, "labelle" => "Sipilou", "region_id" => 21, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 85, "labelle" => "Zouan-Hounien", "region_id" => 21, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 86, "labelle" => "Bondoukou", "region_id" => 22, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 87, "labelle" => "Koun-Fao", "region_id" => 22, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 88, "labelle" => "Sandégué", "region_id" => 22, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 89, "labelle" => "Tanda", "region_id" => 22, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 90, "labelle" => "Transua", "region_id" => 22, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 91, "labelle" => "Daoukro", "region_id" => 23, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 92, "labelle" => "M'Bahiakro", "region_id" => 23, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 93, "labelle" => "Ouellé", "region_id" => 23, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 94, "labelle" => "Prikro", "region_id" => 23, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 95, "labelle" => "Abengourou", "region_id" => 24, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 96, "labelle" => "Agnibilékrou", "region_id" => 24, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 97, "labelle" => "Bettié", "region_id" => 24, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 98, "labelle" => "Béoumi", "region_id" => 25, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 99, "labelle" => "Botro", "region_id" => 25, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 100, "labelle" => "Bouaké", "region_id" => 25, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 101, "labelle" => "Sakassou", "region_id" => 25, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 102, "labelle" => "Didiévi", "region_id" => 26, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 103, "labelle" => "Djékanou", "region_id" => 26, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 104, "labelle" => "Tiébissou", "region_id" => 26, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 105, "labelle" => "Toumodi", "region_id" => 26, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 106, "labelle" => "Daloa", "region_id" => 28, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 107, "labelle" => "Issia", "region_id" => 28, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 108, "labelle" => "Vavoua", "region_id" => 28, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 109, "labelle" => "Zoukougbeu", "region_id" => 28, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 110, "labelle" => "Bonon", "region_id" => 29, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 111, "labelle" => "Bouaflé", "region_id" => 29, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 112, "labelle" => "Gohitafla", "region_id" => 29, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 113, "labelle" => "Sinfra", "region_id" => 29, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 114, "labelle" => "Zuénoula", "region_id" => 29, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 115, "labelle" => "Dabakala", "region_id" => 30, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 116, "labelle" => "Katiola", "region_id" => 30, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 117, "labelle" => "Niakaramadougou", "region_id" => 30, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 118, "labelle" => "Arrah", "region_id" => 31, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 119, "labelle" => "Bongouanou", "region_id" => 31, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 120, "labelle" => "M'Batto", "region_id" => 31, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 121, "labelle" => "Bocanda", "region_id" => 32, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 122, "labelle" => "Dimbokro", "region_id" => 32, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],
            ["id" => 123, "labelle" => "Kouassi-Kouassikro", "region_id" => 32, "created_at" => Carbon::now(), "updated_at" => Carbon::now()],


        ];

        Ville::insert($villes);
    }
}
