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
        Schema::create('realiseepar', function (Blueprint $table) {
           
            $table->unsignedBigInteger('id_rapport_analystique');
            $table->unsignedBigInteger('id_utilisateur');
        
            // Foreign key constraints
            $table->foreign('id_rapport_analystique')->references('id_rapport_analystique')->on('rapport_analystique')->onDelete('cascade');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur')->onDelete('cascade');
            $table->primary(['id_rapport_analystique', 'id_utilisateur']);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realiseepar');
    }
};
