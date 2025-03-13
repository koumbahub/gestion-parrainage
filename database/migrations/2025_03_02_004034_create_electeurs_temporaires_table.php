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
        Schema::create('electeurs_temporaires', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('historique_upload_id');
            $table->string('numero_cin');
            $table->string('numero_electeur');
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->enum('sexe',['masculin','feminin']);
            $table->string('adresse');
            $table->string('bureau_vote');
            $table->string('status')->default('en_attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('electeurs_temporaires');
    }
};
