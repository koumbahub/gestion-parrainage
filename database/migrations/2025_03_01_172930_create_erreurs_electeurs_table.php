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
        Schema::create('erreurs_electeurs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('historique_upload_id');
            $table->string('numero_cin');
            $table->string('numero_electeur');
            $table->text('description_erreur');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erreurs_electeurs');
    }
};
