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
        Schema::create('association_departement_service', function (Blueprint $table) {
            
            $table->unsignedBigInteger('id_departement');
            $table->unsignedBigInteger('id_service');
          

            $table->foreign('id_departement')->references('id_departement')->on('departement')->onDelete('cascade');
            $table->foreign('id_service')->references('id_service')->on('service')->onDelete('cascade');

            $table->primary(['id_departement', 'id_service']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_departement_service');
    }
};
