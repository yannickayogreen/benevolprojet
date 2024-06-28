<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('benevoles', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->nullable();
            $table->string('name')->nullable();
            $table->string('age')->nullable();
            $table->string('tranche')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('date_naissance')->nullable();
            $table->string('sexe')->nullable();
            $table->string('nationnalite')->nullable();
            $table->string('contact')->nullable();
            $table->string('contact2')->nullable();
            $table->string('piece')->nullable();
            $table->string('autre_piece')->nullable();
            $table->string('num_piece')->nullable();
            $table->string('matrimoniale')->nullable();
            $table->string('sous_prefecture')->nullable();
            $table->string('departement')->nullable();
            $table->string('regions')->nullable();
            $table->string('district')->nullable();
            $table->string('handicap')->nullable();
            $table->string('type_district')->nullable();
            $table->string('scolarise')->nullable();
            $table->string('niveau_scolarise')->nullable();
            $table->string('preciser_niveau_scolarise')->nullable();
            $table->string('diplome')->nullable();
            $table->string('diplome_traite')->nullable();
            $table->string('preciser_diplome')->nullable();
            $table->string('situation_pro')->nullable();
            $table->string('preciser_situation')->nullable();
            $table->string('presonne_contacter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benevoles');
    }
};
