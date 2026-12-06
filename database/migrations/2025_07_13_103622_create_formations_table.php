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
        Schema::create('formations', function (Blueprint $table) {
            $table->id();

            $table->string('nom');

            $table->enum('cycle',['Licence','Master', 'Doctorat'])->default('Licence');            
            $table->enum('niveau',[1, 2, 3, 4, 5, 6, 7, 8, 9, 10])->default(1);            
            $table->string('désignation');

            $table->timestamps();
            $table->softDeletes();

            
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
