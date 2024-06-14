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
        Schema::table('missions', function (Blueprint $table) {
            $table->foreign('userId')->references('id')->on('users')->onDelete('set null');
            $table->foreign('structureId')->references('id')->on('structures')->onDelete('cascade');
            $table->foreign('categorieId')->references('id')->on('categorie_missions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->dropForeign(['structureId']);
            $table->dropForeign(['categorieId']);
        });
    }
};
