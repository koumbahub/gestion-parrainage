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
        Schema::create('electeurs', function (Blueprint $table) {
            $table->id();
            $table->string('numero_electeur')->unique();
            $table->string('numero_cin')->unique();
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->enum('sexe',['masculin','féminin']);
            $table->string('adresse');
            $table->string('bureau_vote');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('electeurs');
    }
};
