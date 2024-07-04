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
            $table->json('types')->nullable();
            $table->json('sexe')->nullable();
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
