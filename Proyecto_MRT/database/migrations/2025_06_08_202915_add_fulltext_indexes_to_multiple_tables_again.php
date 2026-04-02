<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Importar DB para ejecutar sentencias raw

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Se usarán sentencias raw SQL para FULLTEXT, ya que Laravel no tiene un helper directo
        // para añadir/eliminar FULLTEXT en 'Schema::table' de forma condicional.
        // Usamos DROP INDEX IF EXISTS para mayor seguridad si un intento anterior falló.

        // Productos
        // Primero, intentar eliminar el índice si existe para evitar 'Duplicate key name'
        DB::statement('DROP INDEX IF EXISTS productos_search_index ON productos');
        // Luego, añadir el índice FULLTEXT
        DB::statement('ALTER TABLE productos ADD FULLTEXT INDEX productos_search_index (nombre, descripcion, codigo)');

        // Caracteristicas (para Marcas, Modelos, Categorías)
        DB::statement('DROP INDEX IF EXISTS caracteristicas_search_index ON caracteristicas');
        DB::statement('ALTER TABLE caracteristicas ADD FULLTEXT INDEX caracteristicas_search_index (nombre, descripcion)');

        // Presentaciones
        DB::statement('DROP INDEX IF EXISTS presentaciones_sigla_fulltext ON presentaciones');
        DB::statement('ALTER TABLE presentaciones ADD FULLTEXT INDEX presentaciones_sigla_fulltext (sigla)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir los índices FULLTEXT creados
        // Usamos IF EXISTS para que no falle si el índice ya no existe.
        DB::statement('DROP INDEX IF EXISTS productos_search_index ON productos');
        DB::statement('DROP INDEX IF EXISTS caracteristicas_search_index ON caracteristicas');
        DB::statement('DROP INDEX IF EXISTS presentaciones_sigla_fulltext ON presentaciones');
    }
};
