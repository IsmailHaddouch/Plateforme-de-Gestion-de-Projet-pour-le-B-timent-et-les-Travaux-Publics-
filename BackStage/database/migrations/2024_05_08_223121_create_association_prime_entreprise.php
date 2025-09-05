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
        Schema::create('association_prime_entreprise', function (Blueprint $table) {
            $table->unsignedBigInteger('id_prime');
            $table->unsignedBigInteger('id_entreprise');
            
            // Foreign key constraints
            $table->foreign('id_prime')->references('id_prime')->on('prime')->onDelete('cascade');
            $table->foreign('id_entreprise')->references('id_entreprise')->on('entreprise')->onDelete('cascade');
            $table->primary(['id_prime', 'id_entreprise']);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_prime_entreprise');
    }
};
