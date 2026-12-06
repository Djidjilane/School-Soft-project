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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->date('date_inscription');
            $table->string('année_scolaire'); // Renommer pour plus de clarté
            $table->enum('etat', ['nouveau', 'redoublement', 'reprise']); // Correction orthographe$table->enum('etat',['Redouble', 'Passe', 'En Cours'])->default('En Cours');            

            $table->enum('modalité_paiement', ['Payant', 'Bourse', 'Demi_Bourse']); // Correction orthographe$table->enum('etat',['Redouble', 'Passe', 'En Cours'])->default('En Cours');            
            $table->foreignId('idFormation')->constrained('formations')->cascadeOnDelete();
            $table->foreignId('idEtudiant')->constrained('etudiants')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['idEtudiant', 'idFormation', 'année_scolaire']); // Éviter les doublons

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
