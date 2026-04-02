<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importamos HasMany

class TipoProducto extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada al modelo
    protected $table = 'tipos_producto';

    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado'
    ];

    // Casting de atributos a tipos de datos nativos
    protected $casts = [
        'estado' => 'boolean',
    ];

    /**
     * Define la relación: Un TipoProducto puede tener muchos Productos.
     */
    public function productos(): HasMany
    {
        // 'tipo_producto_id' es la clave foránea en la tabla 'productos'
        // que hace referencia a la 'id' de 'tipos_producto'.
        // Si la clave foránea no sigue la convención 'tipo_producto_id',
        // deberías especificarla como segundo argumento aquí.
        return $this->hasMany(Producto::class, 'tipo_producto_id');
    }

    /**
     * Mutator para obtener el estado como texto (Activo/Desactivado).
     */
    public function getEstadoTextoAttribute(): string
    {
        return $this->estado ? 'Activo' : 'Desactivado';
    }
}
