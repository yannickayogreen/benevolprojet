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
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('structure_id')->nullable();
            $table->json('reference')->nullable();
            $table->string('type_mission')->nullable();
            $table->string('titre')->nullable();
            $table->text('description')->nullable();
            $table->string('lieu')->nullable();
            $table->string('statut')->nullable();
            $table->string('rapport')->nullable();
            $table->timestamp('date_debut')->nullable();
            $table->timestamp('date_fin')->nullable();
            $table->integer('effectif')->nullable();
            $table->json('conditions')->nullable();
            $table->json('specification_age')->nullable();
            $table->string('types')->nullable();
            $table->string('sexe')->nullable();
            $table->json('situation_pro')->nullable();
            $table->string('rapport_structure')->nullable();
            $table->string('mission_note')->nullable();
            $table->string('structure_note')->nullable();
            $table->string('rapport_oscn')->nullable();
            $table->string('rapport_chef_equipe')->nullable();
            $table->string('chef')->nullable();

            $table->string('raison')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('missions');
    }
};
