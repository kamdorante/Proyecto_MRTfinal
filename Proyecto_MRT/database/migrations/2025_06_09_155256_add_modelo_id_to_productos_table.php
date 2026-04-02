<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModeloIdToProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productos', function (Blueprint $table) {
            // Añade la columna modelo_id como un entero anulable
            // Podrías querer que sea unsigned si es una clave foránea
            $table->unsignedBigInteger('modelo_id')->nullable()->after('marca_id'); // Ajusta 'after' según sea necesario

            // Añade una restricción de clave foránea (altamente recomendada para la integridad de los datos)
            // Esto asume que la tabla 'modelos' existe y tiene una clave primaria 'id'
            $table->foreign('modelo_id')->references('id')->on('modelos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            // Primero elimina la restricción de clave foránea
            $table->dropForeign(['modelo_id']);
            // Luego elimina la columna
            $table->dropColumn('modelo_id');
        });
    }
}