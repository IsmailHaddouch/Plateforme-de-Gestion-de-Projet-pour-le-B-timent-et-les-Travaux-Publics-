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
        Schema::create('association_projet_tache', function (Blueprint $table) {
    
            $table->unsignedBigInteger('id_projet');
            $table->unsignedBigInteger('id_tache');
            
            // Foreign key constraints
            $table->foreign('id_projet')->references('id_projet')->on('projet')->onDelete('cascade');
            $table->foreign('id_tache')->references('id_tache')->on('tache')->onDelete('cascade');
            $table->primary(['id_projet', 'id_tache']);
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
        Schema::dropIfExists('association_projet_tache');
    }
};
