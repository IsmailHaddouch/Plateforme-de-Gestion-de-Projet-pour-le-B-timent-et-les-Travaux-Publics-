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
        Schema::create('association_pointage_entreprise', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pointage');
            $table->unsignedBigInteger('id_entreprise');


            $table->foreign('id_pointage')->references('id_pointage')->on('pointage')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');

            
            $table->primary(['id_pointage', 'id_entreprise']);




        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_pointage_entreprise');
    }
};
