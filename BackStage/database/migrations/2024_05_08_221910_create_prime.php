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
        Schema::create('prime', function (Blueprint $table) {
            $table->id('id_prime');
            $table->unsignedBigInteger('id_type_prime');
            $table->string('nom_prime');
            $table->double('montant');

            $table->foreign('id_type_prime')->references('id_type_prime')->on('type_prime')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prime');
    }
};
