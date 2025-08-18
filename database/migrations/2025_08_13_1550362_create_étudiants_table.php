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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prénom');
            $table->date('date_de_naissance');
            $table->date('date_inscription');            
            $table->string('photo');
            $table->string('num');     
            $table->string('année_académique');            
            $table->string('adresse');     
            $table->string('parent1_nom');     
            $table->string('parent1_tel');     
            $table->string('parent2_nom');     
            $table->string('parent2_tel');     
            $table->string('nationalité');     
            $table->enum('sexe',['Masculin', 'Féminin']);
            $table->enum('mode_inscription',['Payant', 'Bourse', 'Demi_Bourse']);            
            $table->enum('etat',['Redouble', 'Passe']);            
            $table->foreignId('idFormation')->constrained('formations')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
