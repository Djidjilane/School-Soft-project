<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prénom');
            $table->date('date_de_naissance');
            $table->string('photo');
            $table->string('num');     
            $table->string('adresse');     
            $table->string('parent1_nom')->nullable();     
            $table->string('parent1_tel')->nullable();     
            $table->string('parent2_nom')->nullable();     
            $table->string('parent2_tel')->nullable();     
            $table->string('nationalité');     
            $table->enum('sexe',['Masculin', 'Féminin']);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
