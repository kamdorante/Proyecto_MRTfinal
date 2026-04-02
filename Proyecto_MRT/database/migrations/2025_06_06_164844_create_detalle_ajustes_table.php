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
        Schema::create('detalle_ajustes', function (Blueprint $table) {
            $table->id(); // ID autoincremental para cada detalle
            $table->foreignId('ajuste_id')->constrained('ajustes')->onDelete('cascade'); // Clave foránea al ajuste principal
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade'); // Clave foránea al producto ajustado
            $table->foreignId('ubicacion_id')->constrained('ubicaciones')->onDelete('cascade'); // Clave foránea a la ubicación del ajuste

            $table->integer('cantidad_anterior'); // Cantidad del producto en ESA UBICACIÓN antes del ajuste
            $table->integer('cantidad_ajustada'); // La cantidad neta que se sumó (+) o restó (-)
            $table->integer('cantidad_final'); // Cantidad del producto en ESA UBICACIÓN después del ajuste

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ajustes');
    }
};