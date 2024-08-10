<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('structure_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('prenoms')->nullable();
            $table->string('age')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('sexe')->nullable();
            $table->string('nationnalite')->nullable();
            $table->string('contact')->nullable();
            $table->string('contact2')->nullable();
            $table->string('piece')->nullable();
            $table->string('num_piece')->nullable();
            $table->string('lieu_residence')->nullable();
            $table->string('type_handicap')->nullable();
            $table->string('photo')->default('profile_photos/profile.jpg');
            $table->string('handicap')->nullable();
            $table->string('scolarise')->nullable();
            $table->string('diplome')->nullable();
            $table->string('situation_pro')->nullable();
            $table->string('situation_acad')->nullable();
            $table->string('langue')->nullable();
            $table->string('disponibilite')->nullable();
            $table->boolean('old_benevole')->nullable();
            $table->string('type_inscription')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('region')->nullable();
            $table->string('ville')->nullable();
            $table->string('CV')->nullable();
            $table->string('piece_joint')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        DB::table('users')->insert(array(
            array(
                'nom'    => 'amouan',
                'prenoms'    => 'adja yannick',
                'email'    => 'amouanadjayannick@gmail.com',
                'password' => Hash::make('12345678'),
                'contact'   => '+2250140985168',
                'role_id'   => '1',
                'created_at' => now(),
                'updated_at' => now(),
                )
            ));

            DB::table('users')->insert(array(
                array(
                    'nom'    => 'amouan',
                    'prenoms'    => 'adja yannick',
                    'email'    => 'amouanadjayannick1@gmail.com',
                    'password' => Hash::make('12345678'),
                    'contact'   => '+2250140985167',
                    'role_id'   => '2',
                    'created_at' => now(),
                    'updated_at' => now(),
                    )
                ));

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
