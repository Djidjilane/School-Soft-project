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
        Schema::table('u_e_s', function(Blueprint $table){
            $table->foreign('idFormation')->references('id')->on('formations')->onDelete('cascade');
        });
        Schema::table('u_e__u_c_u_e_s', function(Blueprint $table){
            $table->foreign('idUE')->references('id')->on('u_e_s')->onDelete('cascade');
        });
        Schema::table('u_e__u_c_u_e_s', function(Blueprint $table){
            $table->foreign('idECUE')->references('id')->on('e_c_u_e_s')->onDelete('cascade');
        });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
