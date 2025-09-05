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
        Schema::create('association_matiere_premiere_stock', function (Blueprint $table) {
            $table->unsignedBigInteger('id_matiere_premiere');
            $table->unsignedBigInteger('id_stock');
            $table->integer('quantite');
            $table->date('Date_dentree');
            $table->date('Date_sortie');
            
            // Foreign keys
            $table->foreign('id_matiere_premiere')->references('id_matiere_premiere')->on('lesmatierspremier')->onDelete('cascade');
            $table->foreign('id_stock')->references('id_stock')->on('stock')->onDelete('cascade');

            // Unique constraint to prevent duplicate associations
            $table->primary(['id_matiere_premiere', 'id_stock']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_matiere_premiere_stock');
    }
};
