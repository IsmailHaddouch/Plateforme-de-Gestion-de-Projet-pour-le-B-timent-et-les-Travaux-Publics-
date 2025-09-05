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
        Schema::create('association_departement_entreprise', function (Blueprint $table) {
            $table->unsignedBigInteger('id_departement');
            $table->unsignedBigInteger('id_entreprise');

            // Foreign key constraints
            $table->foreign('id_departement')->references('id_departement')->on('departement')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');
            $table->primary(['id_departement', 'id_entreprise']);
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
        Schema::dropIfExists('association_departement_entreprise');
    }
};
