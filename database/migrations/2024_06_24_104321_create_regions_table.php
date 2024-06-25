<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('labelle');
            $table->timestamps();
        });

        DB::table('regions')->truncate();

        DB::table('regions')->insert([
            ['id' => 1, 'labelle' => 'Bafing'],
            ['id' => 2, 'labelle' => 'Bagoué'],
            ['id' => 3, 'labelle' => 'Béré'],
            ['id' => 4, 'labelle' => 'Bounkani'],
            ['id' => 5, 'labelle' => 'Folon'],
            ['id' => 6, 'labelle' => 'Kabadougou'],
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
            ['id' => 32, 'labelle' => 'N\'Zi'],
            ['id' => 33, 'labelle' => 'Abidjan'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
