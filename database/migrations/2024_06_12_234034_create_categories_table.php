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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->timestamps();
        });
        DB::table('categories')->insert([
            ['nom'=>'Education'],
            ['nom'=>'Environnement'],
            ['nom'=>'Agriculture'],
            ['nom'=>'Développement communautaire'],
            ['nom'=>'Santé'],
            ['nom'=>'Technique'],
            ['nom'=>'Informatique']
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
