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
        Schema::create('soustypedeconstruction', function (Blueprint $table) {
            $table->id('id_st_constr');
            $table->string('nom_st_constr');
            $table->string('Descripsion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soustypedeconstruction');
    }
};
