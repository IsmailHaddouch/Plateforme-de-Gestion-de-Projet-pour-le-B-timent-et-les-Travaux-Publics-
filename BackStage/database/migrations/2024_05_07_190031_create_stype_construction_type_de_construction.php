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
        Schema::create('stype_construction_type_de_construction', function (Blueprint $table) {
            $table->unsignedBigInteger('id_st_constr');
            $table->unsignedBigInteger('id_typeconst');
            
            $table->foreign('id_st_constr')->references('id_st_constr')->on('soustypedeconstruction')->onDelete('cascade');
            $table->foreign('id_typeconst')->references('id_typeconst')->on('typedeconstruction')->onDelete('cascade');
            
            $table->primary(['id_st_constr', 'id_typeconst']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stype_construction_type_de_construction');
    }
};
