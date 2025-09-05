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
        Schema::create('association_pointage_employe_chantier', function (Blueprint $table) {
        
            $table->unsignedBigInteger('id_pointage');
            $table->unsignedBigInteger('id_employe');
            $table->unsignedBigInteger('id_chantier');
        
            // Foreign key constraints
            $table->foreign('id_pointage')->references('id_pointage')->on('pointage')->onDelete('cascade');
            $table->foreign('id_employe')->references('id_employe')->on('employe')->onDelete('cascade');
            $table->foreign('id_chantier')->references('id_chantier')->on('chantier')->onDelete('cascade');
            $table->primary(['id_pointage', 'id_employe','id_chantier']);
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_pointage_employe_chantier');
    }
};
