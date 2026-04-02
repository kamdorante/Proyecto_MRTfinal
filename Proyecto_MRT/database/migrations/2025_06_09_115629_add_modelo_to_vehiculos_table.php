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
        Schema::table('vehiculos', function (Blueprint $table) {
            // Eliminar el campo 'modelo' existente
            $table->dropColumn('modelo');
            $table->foreignId('modelo_id')->constrained('modelos')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('modelo_id');
            $table->string('modelo')->nullable(); 
        });
    }
};