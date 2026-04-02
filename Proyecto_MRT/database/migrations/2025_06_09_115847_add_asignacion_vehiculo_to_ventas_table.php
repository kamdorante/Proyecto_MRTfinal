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
       Schema::table('ventas', function (Blueprint $table) {
            // Agregar el campo asignacion_vehiculo_id como una clave foránea
            $table->foreignId('asignacion_vehiculo_id')->nullable()->constrained()->cascadeOnDelete();
            
            // Si deseas que este campo sea obligatorio, elimina el método ->nullable()
            // $table->foreignId('asignacion_vehiculo_id')->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // Eliminar el campo asignacion_vehiculo_id
            $table->dropForeign(['asignacion_vehiculo_id']);
            $table->dropColumn('asignacion_vehiculo_id');
        });
    }
};