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
        Schema::create('association_entreprise_materiel', function (Blueprint $table) {
            $table->unsignedBigInteger('id_materiel');
            $table->unsignedBigInteger('id_entreprise');
            $table->foreign('id_materiel')->references('id_materiel')->on('materiel_interne');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise');
            $table->primary(['id_materiel','id_entreprise']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_entreprise_materiel');
    }
};
