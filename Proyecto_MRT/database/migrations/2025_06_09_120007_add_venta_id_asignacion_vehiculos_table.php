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
        Schema::table('asignacion_vehiculos', function (Blueprint $table) {
            // Asegúrate de que no exista ya para evitar errores
            if (!Schema::hasColumn('asignacion_vehiculos', 'venta_id')) {
                $table->foreignId('venta_id')->nullable()->constrained()->cascadeOnDelete();
            }
        });
    }

    /**php 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asignacion_vehiculos', function (Blueprint $table) {
            if (Schema::hasColumn('asignacion_vehiculos', 'venta_id')) {
                $table->dropForeign(['venta_id']);
                $table->dropColumn('venta_id');
            }
        });
    }
};