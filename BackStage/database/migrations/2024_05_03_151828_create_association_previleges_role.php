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
        Schema::create('association_privileges_role', function (Blueprint $table) {
           
            $table->unsignedBigInteger('id_privilege');
            $table->unsignedBigInteger('id_role');
            

           
            $table->foreign('id_privilege')->references('id_priveleges')->on('privileges')->onDelete('cascade');
            $table->foreign('id_role')->references('id_role')->on('role')->onDelete('cascade');

            // Unique constraint to prevent duplicate associations
            $table->primary(['id_privilege', 'id_role']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_privileges_role');
    }
}
;
