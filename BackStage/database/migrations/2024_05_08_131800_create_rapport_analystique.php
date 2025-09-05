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
        Schema::create('rapport_analystique', function (Blueprint $table) {
            $table->id('id_rapport_analystique');
            $table->string('fichier_rapport_analystique');
            $table->string('rubrique_rapport_analystique');
            $table->date('date_rapport_analystique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapport_analystique');
    }
};
