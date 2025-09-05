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
        Schema::create('association_risque_type_risque', function (Blueprint $table) {
            $table->unsignedBigInteger('id_risque');
            $table->unsignedBigInteger('id_type_risque');

            $table->foreign('id_risque')->references('id_risque')->on('risque')->onDelete('cascade');
            $table->foreign('id_type_risque')->references('id_type_risque')->on('type_risque')->onDelete('cascade');

            $table->primary(['id_risque', 'id_type_risque']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_risque_type_risque');
    }
};
