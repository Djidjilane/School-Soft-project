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
        Schema::create('u_e__u_c_u_e_s', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger(column: 'idUE');
            $table->unsignedBigInteger(column: 'idECUE');
            $table->integer('nbrHcours');
            $table->integer('nbrHTD');
            $table->integer('nbrHTPE');
            $table->integer('crédits_ecue');
            $table->unique(['idUE', 'idECUE']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('u_e__u_c_u_e_s');
    }
};
