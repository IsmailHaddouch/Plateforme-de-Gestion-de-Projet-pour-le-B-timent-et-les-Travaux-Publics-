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
        Schema::create('stage', function (Blueprint $table) {
            $table->id('id_Stage');
            $table->string('Stage_Name');
            $table->string('Description');
            $table->string('Couleur');
            $table->date('Date_debut');
            $table->date('Date_fin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stage');
    }
};
