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
        Schema::create('chantier', function (Blueprint $table) {
            $table->id('id_chantier');
            $table->string('nom_chantier');
            $table->string('adresse');
            $table->decimal('Lat');
            $table->date('Date_debut');
            $table->date('Date_fin');
            $table->decimal('budjet');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chantier');
    }
}
;