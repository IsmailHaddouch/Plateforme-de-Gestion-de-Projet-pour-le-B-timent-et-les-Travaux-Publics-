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
        Schema::create('association_produit_stock', function (Blueprint $table) {
         
            $table->unsignedBigInteger('id_produit');
            $table->unsignedBigInteger('id_stock');
            $table->integer('quantite');

            $table->foreign('id_produit')->references('id_produit')->on('produit')->onDelete('cascade');
            $table->foreign('id_stock')->references('id_stock')->on('stock')->onDelete('cascade');

            $table->primary(['id_produit', 'id_stock']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_produit_stock');
    }
};
