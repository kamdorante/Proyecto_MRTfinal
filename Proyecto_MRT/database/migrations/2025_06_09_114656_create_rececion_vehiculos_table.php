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
        Schema::create('recepcion_vehiculos', function (Blueprint $table) {
            $table->id();
            // Relación con el cliente que recibe el servicio
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            // Relación con el vehículo (suponiendo que tienes una tabla de vehículos)
            $table->foreignId('vehiculo_id')->constrained()->onDelete('cascade');
            // Relación con el usuario que recibe el servicio (suponiendo que tienes una tabla de usuarios)
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            // Campos adicionales que podrías necesitar
            $table->dateTime('fecha_recepcion');
            $table->string('observaciones')->nullable();
            $table->string('video')->nullable();
            $table->tinyInteger('estado')->default(1); // 1 para activo, 0 para inactivo, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recepcion__vehiculos');
    }
};