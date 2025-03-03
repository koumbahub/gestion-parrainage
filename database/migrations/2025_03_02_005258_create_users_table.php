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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('prenom');

            $table->enum('role', ['agent', 'candidat', 'electeur', 'admin'])->default('electeur');

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('numero_electeur')->unique()->nullable();
            $table->string('numero_cin')->unique()->nullable();
            $table->string('telephone')->unique()->nullable();
            $table->string('adresse')->nullable();            
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('sexe')->nullable();
            $table->string('bureau_vote')->nullable();
            $table->string('parti')->nullable();
            $table->string('slogan')->nullable();
            $table->string('photo')->nullable();
            $table->string('couleurs')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::dropIfExists('users');
    }
};