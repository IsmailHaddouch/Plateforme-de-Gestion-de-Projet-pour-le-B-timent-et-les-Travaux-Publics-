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
        Schema::create('association_type_prime_entreprise', function (Blueprint $table) {
            $table->unsignedBigInteger('id_type_prime');
            $table->unsignedBigInteger('id_entreprise');

            // Foreign key constraints
            $table->foreign('id_type_prime')->references('id_type_prime')->on('type_prime')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');
            $table->primary(['id_type_prime', 'id_entreprise']);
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
        Schema::dropIfExists('association_type_entreprise');
    }
};
