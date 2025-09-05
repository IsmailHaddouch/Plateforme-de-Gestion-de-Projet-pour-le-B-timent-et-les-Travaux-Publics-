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
        Schema::create('typedocument_entreprise', function (Blueprint $table) {
            $table->unsignedBigInteger('id_typedocument');
            $table->unsignedBigInteger('id_entreprise');

            $table->foreign('id_typedocument')->references('id_typedocument')->on('typedocument')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');

            $table->primary(['id_typedocument', 'id_entreprise']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('typedocument_entreprise');
    }
};

