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
        Schema::create('rel_materiel_fournisseur', function (Blueprint $table) {
           
            $table->unsignedBigInteger('materiel_id');
            $table->unsignedBigInteger('fournisseur_id');
           
           

            // Foreign keys
            $table->foreign('materiel_id')->references('id_materiel')->on('materiel_fournisseur')->onDelete('cascade');
            $table->foreign('fournisseur_id')->references('id_fournisseur')->on('fournisseurs')->onDelete('cascade');

            // Unique constraint to prevent duplicate associations
            $table->primary(['materiel_id', 'fournisseur_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rel_materiel_fournisseur');
    }
};

