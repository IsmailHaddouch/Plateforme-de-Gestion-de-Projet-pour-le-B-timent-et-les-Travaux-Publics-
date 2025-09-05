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
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->id('id_utilisateur');
            $table->unsignedBigInteger('id_role');
            $table->foreign('id_role')->references('id_role')->on('role');
            $table->string('nom_utilisateur');
            $table->string('prenom_utilisateur');
            $table->string('mot_de_pass');
            $table->string('Email');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateur');
    }
};
