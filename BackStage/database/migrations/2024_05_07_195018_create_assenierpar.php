<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assenierpar', function (Blueprint $table) {
           
            $table->unsignedBigInteger('id_utilisateur');
            $table->unsignedBigInteger('id_tache');

            // Foreign key constraints
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur')->onDelete('cascade');
            $table->foreign('id_tache')->references('id_tache')->on('tache')->onDelete('cascade');
            $table->primary(['id_utilisateur', 'id_tache']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assenier_par');
    }
};
