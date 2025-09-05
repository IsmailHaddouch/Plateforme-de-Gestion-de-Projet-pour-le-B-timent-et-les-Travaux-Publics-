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
        Schema::create('association_chantier_employe', function (Blueprint $table) {
           
            $table->unsignedBigInteger('id_chantier');
            $table->unsignedBigInteger('id_employe');
          

            $table->foreign('id_chantier')->references('id_chantier')->on('chantier')->onDelete('cascade');
            $table->foreign('id_employe')->references('id_employe')->on('employe')->onDelete('cascade');
            $table->primary(['id_chantier', 'id_employe']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_chantier_employe');
    }
};
