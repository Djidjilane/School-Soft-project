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
        Schema::create('u_e_s', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->integer('crédits');            
            $table->enum('semestre',[1, 2, 3, 4, 5, 6, 7, 8, 9, 10])->default(1);            
            $table->enum('typeUE',['Fondamentale', 'Spécialité', 'Méthodologie', 'Culture Générale']);            
            $table->unsignedBigInteger(column: 'idFormation');
;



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
