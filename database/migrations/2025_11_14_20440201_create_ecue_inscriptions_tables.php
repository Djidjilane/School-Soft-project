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
        Schema::create('ecue_inscription', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idECUE')->constrained('e_c_u_e_s')->cascadeOnDelete();
            $table->foreignId('idInscription')->constrained('inscriptions')->cascadeOnDelete();
            $table->float('note1_controle_continu')->nullable();
            $table->float('note2_controle_continu')->nullable();
            $table->float('note_examen_terminal')->nullable();
            $table->float('note_rattrapage')->nullable();
            $table->date('date_evaluation')->nullable();
            $table->float('note_reprise')->nullable();
            $table->boolean('est_reprise')->default(false);
      
            $table->float('moyenne')->nullable();
            $table->unique(['idECUE', 'idInscription']);

            $table->timestamps();
        });
    }

    /**
     *


    
     * Run the migrations.
     */


    /**
     * Reverse the migrations.
     */
    

     
    public function down(): void
    {
        Schema::dropIfExists('ecue_inscription');
    }
};
