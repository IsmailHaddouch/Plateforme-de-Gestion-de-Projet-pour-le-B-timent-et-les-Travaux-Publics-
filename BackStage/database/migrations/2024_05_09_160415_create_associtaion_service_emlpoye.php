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
        Schema::create('association_service_employe', function (Blueprint $table) {
            $table->unsignedBigInteger('id_service');
            $table->unsignedBigInteger('id_employe');

            // Foreign key constraints
            $table->foreign('id_service')->references('id_service')->on('service')->onDelete('cascade');
            $table->foreign('id_employe')->references('id_employe')->on('employe')->onDelete('cascade');
            $table->primary(['id_service', 'id_employe']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('association_service_employe');
    }
};

