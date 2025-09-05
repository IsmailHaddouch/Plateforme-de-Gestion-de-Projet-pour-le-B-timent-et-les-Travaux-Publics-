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
        Schema::create('association_fournisseur_entreprise', function (Blueprint $table) {
           
            $table->unsignedBigInteger('fournisseur_id');
            $table->unsignedBigInteger('entreprise_id');
            

            // Foreign keys
            $table->foreign('fournisseur_id')->references('id_fournisseur')->on('fournisseurs')->onDelete('cascade');
            $table->foreign('entreprise_id')->references('id_entreprise')->on('entreprise')->onDelete('cascade');

            // Unique constraint to prevent duplicate associations
            $table->primary(['fournisseur_id', 'entreprise_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_fournisseur_entreprise');
    }
};
