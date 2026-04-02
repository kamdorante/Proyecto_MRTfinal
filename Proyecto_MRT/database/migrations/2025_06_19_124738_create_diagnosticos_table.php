<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Crea la tabla 'diagnosticos'
        Schema::create('diagnosticos', function (Blueprint $table) {
            $table->id(); // Columna de ID autoincremental como clave primaria

            // Clave foránea para relacionar el diagnóstico con una recepción de vehículo
            // Esto permite obtener toda la información de 'recepcion_vehiculos'
            $table->foreignId('recepcion_vehiculo_id')
                  ->constrained('recepcion_vehiculos')
                  ->onDelete('cascade'); // Si se elimina la recepción, se eliminan los diagnósticos asociados

            // Clave foránea para relacionar el diagnóstico con el empleado (mecánico) que lo realizó
            $table->foreignId('empleado_id')
                  ->constrained('empleados')
                  ->onDelete('cascade'); // Si se elimina el empleado, se eliminan los diagnósticos asociados

            $table->dateTime('fecha_diagnostico'); // Fecha y hora en que se realiza el diagnóstico

            // Campo de texto para las observaciones generales del mecánico
            $table->text('observaciones_mecanico')->nullable();

            // Campo de texto para el diagnóstico detallado del problema o estado del vehículo
            $table->text('diagnostico_detallado')->nullable();

            // Campo de texto para las acciones o servicios que el mecánico propone realizar
            $table->text('acciones_propuestas')->nullable();

            // Kilometraje actual del vehículo al momento del diagnóstico (puede variar desde la recepción)
            $table->integer('kilometraje_actual')->nullable();

            $table->text('respuesta_cliente')->nullable();
            
            // Estado del diagnóstico (ej. 1: Pendiente, 2: Completado, 0: Cancelado)
            $table->tinyInteger('estado')->default(1);

            $table->timestamps(); // Columnas created_at y updated_at para el seguimiento de registros
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Elimina la tabla 'diagnosticos' si se revierte la migración
        Schema::dropIfExists('diagnosticos');
    }
};

