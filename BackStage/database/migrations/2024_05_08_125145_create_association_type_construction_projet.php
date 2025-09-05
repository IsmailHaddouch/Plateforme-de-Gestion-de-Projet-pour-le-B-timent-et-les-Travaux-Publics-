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
        Schema::create('association_type_construction_projet', function (Blueprint $table) {
            $table->unsignedBigInteger('id_typeconst');
            $table->unsignedBigInteger('id_projet');
            
            // Foreign key constraints
            $table->foreign('id_typeconst')->references('id_typeconst')->on('typedeconstruction')->onDelete('cascade');
            $table->foreign('id_projet')->references('id_projet')->on('projet')->onDelete('cascade');
            $table->primary(['id_typeconst', 'id_projet']);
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
        Schema::dropIfExists('association_type_construction_projet');
    }
};
