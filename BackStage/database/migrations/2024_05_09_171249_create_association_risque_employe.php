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
        Schema::create('association_risque_employe', function (Blueprint $table) {
            
            $table->unsignedBigInteger('id_risque');
            $table->unsignedBigInteger('id_employe');
        
            // Foreign key constraints
            $table->foreign('id_risque')->references('id_risque')->on('risque')->onDelete('cascade');
            $table->foreign('id_employe')->references('id_employe')->on('employe')->onDelete('cascade');
            $table->primary(['id_risque', 'id_employe']);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('association_risque_employe');
    }
};
