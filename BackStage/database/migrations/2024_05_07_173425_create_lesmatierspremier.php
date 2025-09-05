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
        Schema::create('lesmatierspremier', function (Blueprint $table) {
            $table->id('id_matiere_premiere');
            $table->string('Nom_Matière_Première');
            $table->string('Description');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesmatierspremier');
    }
};
