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
        Schema::create('association_chantier_polygon', function (Blueprint $table) {
            
            $table->unsignedBigInteger('chantier_id');
            $table->unsignedBigInteger('polygon_id');
            

            
            $table->foreign('chantier_id')->references('id_chantier')->on('chantier')->onDelete('cascade');
            $table->foreign('polygon_id')->references('id_polygon')->on('polygon')->onDelete('cascade');

            
            $table->primary(['chantier_id', 'polygon_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_chantier_polygon');
    }
};



