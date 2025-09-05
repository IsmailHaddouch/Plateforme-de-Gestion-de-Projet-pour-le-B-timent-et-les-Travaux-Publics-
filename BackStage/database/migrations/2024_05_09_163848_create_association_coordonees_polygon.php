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
        Schema::create('association_coordonees_polygon', function (Blueprint $table) {
           
            $table->unsignedBigInteger('id_coordonees');
            $table->unsignedBigInteger('id_polygon');

            // Foreign key constraints
            $table->foreign('id_coordonees')->references('id_coordonees')->on('coordonees')->onDelete('cascade');
            $table->foreign('id_polygon')->references('id_polygon')->on('polygon')->onDelete('cascade');
            $table->primary(['id_coordonees', 'id_polygon']);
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
        Schema::dropIfExists('association_coordonees_polygon');
    }
};
