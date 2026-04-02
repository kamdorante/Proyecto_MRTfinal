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
        Schema::create('modelos', function (Blueprint $table) {
            $table->id();
            // La relación con Caracteristica para el nombre, descripción y estado
            $table->foreignId('caracteristica_id')->constrained('caracteristicas')->cascadeOnDelete();
            // La relación con Marca, ya que un modelo pertenece a una marca
            $table->foreignId('marca_id')->constrained('marcas')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelos');
    }
};