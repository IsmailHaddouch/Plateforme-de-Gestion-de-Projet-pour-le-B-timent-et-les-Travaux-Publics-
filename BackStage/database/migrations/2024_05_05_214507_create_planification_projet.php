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
        Schema::create('planification_projet', function (Blueprint $table) {
            $table->unsignedBigInteger('id_planification');
            $table->unsignedBigInteger('id_projet');
            $table->foreign('id_planification')->references('id_planification')->on('planification')->onDelete('cascade');
            $table->foreign('id_projet')->references('id_projet')->on('projet')->onDelete('cascade');
            $table->primary(['id_planification', 'id_projet']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planification_projet');
    }
};
