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
        Schema::create('candidats', function (Blueprint $table) {
            $table->id();
            $table->string('numero_electeur')->unique();
            $table->string('numero_cin')->unique();
            $table->string('name');  // Ajout du nom du candidat
            $table->string('prenom');  // Ajout du prénom du candidat
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('telephone')->unique();
            $table->string('parti')->nullable();
            $table->string('slogan')->nullable();
            $table->string('photo')->nullable();
            $table->string('couleurs')->nullable();
            $table->string('url')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
