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
        Schema::create('association_service_pointage', function (Blueprint $table) {
            $table->unsignedBigInteger('id_service');
            $table->unsignedBigInteger('id_pointage');
        
            // Foreign key constraints
            $table->foreign('id_service')->references('id_service')->on('service')->onDelete('cascade');
            $table->foreign('id_pointage')->references('id_pointage')->on('pointage')->onDelete('cascade');
            $table->primary(['id_service', 'id_pointage']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_service_pointage');
    }
};
