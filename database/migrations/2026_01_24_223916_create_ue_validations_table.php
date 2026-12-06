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
        Schema::create('ue_validations', function (Blueprint $table) {
            $table->foreignId('idInscription')->constrained('inscriptions')->onDelete('cascade');
            $table->foreignId('idUE')->constrained('ues')->onDelete('cascade');
            $table->boolean('est_valide')->default(false);
            $table->decimal('moyenne', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['idInscription', 'idUE']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ue_validations');
    }
};
