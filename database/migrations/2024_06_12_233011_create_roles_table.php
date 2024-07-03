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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->timestamps();
        });
        DB::table('roles')->insert([
            ['nom'=>'OSCN_administrateur'],
            ['nom'=>'OSCN_structure'],
            ['nom'=>'Enroleur'],
            ['nom'=>'Benevole'],
            ['nom'=>'Benevole_chef'],
            ['nom'=>'Ministre'],
            ['nom'=>'Responsable'],
            ['nom'=>'VIP'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
