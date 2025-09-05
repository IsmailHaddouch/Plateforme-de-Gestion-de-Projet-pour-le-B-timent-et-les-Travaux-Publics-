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
        Schema::create('matiere_premiere_entreprise', function (Blueprint $table) {
          
            $table->unsignedBigInteger('id_matiere_premiere');
            $table->unsignedBigInteger('id_entreprise');
        
            // Foreign key constraints
            $table->foreign('id_matiere_premiere')->references('id_matiere_premiere')->on('lesmatierspremier')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');
            $table->primary(['id_matiere_premiere', 'id_entreprise']);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matiere_premiere_entreprise');
    }
};
