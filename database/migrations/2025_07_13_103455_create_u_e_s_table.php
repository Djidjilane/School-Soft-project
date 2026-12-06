<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ues', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->string('nom');
            $table->integer('crédits');            
            $table->enum('semestre',[1, 2, 3, 4, 5, 6, 7, 8, 9, 10])->default(1);            
            $table->enum('typeUE',['Fondamentale', 'Spécialité', 'Méthodologie', 'Culture Générale']); 
            $table->boolean('est_valide')->default(false); 
            $table->unsignedBigInteger(column: 'idFormation');;
            $table->unique([ 'idFormation', 'code']); // Éviter les doublons



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('u_e_s');
    }
};
