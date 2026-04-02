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
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo',50)->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('precio_estimado')->nullable();
            $table->text('duracion_estimada')->nullable();
            $table->string('img_path',2048)->nullable();
            $table->tinyInteger('estado')->default(1);
            $table->foreignId('categoria_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};