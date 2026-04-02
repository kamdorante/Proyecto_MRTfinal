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
        Schema::create('asignacion_vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recepcion_vehiculo_id')->constrained('recepcion_vehiculos')->onDelete('cascade');
            $table->foreignId('empleado_id')->constrained('empleados')->onDelete('cascade');
            $table->string('codigo', 50)->unique();
            $table->text('descripcion')->nullable();
            $table->decimal('costo_total', 10, 2, true)->nullable();
            $table->dateTime('fecha_asignacion');
            $table->tinyInteger('estado')->default(1); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion__vehiculos');
    }
};