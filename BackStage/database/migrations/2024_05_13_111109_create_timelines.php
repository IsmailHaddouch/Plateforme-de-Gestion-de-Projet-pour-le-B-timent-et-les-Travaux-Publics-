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
        Schema::create('timelines', function (Blueprint $table) {
            $table->id('id_Timeline');
            $table->unsignedBigInteger('id_Stage');
            $table->unsignedBigInteger('id_projet');
            $table->date('Date_debut');
            $table->date('date_déstimation de finition');
            $table->date('Date_fin');


            $table->foreign('id_Stage')->references('id_Stage')->on('Stage')->onDelete('cascade');
            $table->foreign('id_projet')->references('id_projet')->on('projet')->onDelete('cascade');



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelines');
    }
};
