<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleAjuste extends Model
{
    use HasFactory;

    protected $table = 'detalle_ajustes';

    protected $fillable = [
        'ajuste_id',
        'producto_id',
        'ubicacion_id', // Importante para saber dónde se hizo el ajuste
        'cantidad_anterior',
        'cantidad_ajustada',
        'cantidad_final',
    ];

    // Relación: Un detalle de ajuste pertenece a un ajuste principal
    public function ajuste(): BelongsTo
    {
        return $this->belongsTo(Ajuste::class);
    }

    // Relación: Un detalle de ajuste pertenece a un producto
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación: Un detalle de ajuste pertenece a una ubicación
    public function ubicacion(): BelongsTo
    {
        // Aquí usamos 'ubicacion_id' (singular) porque así lo definimos en la migración de detalle_ajustes
        return $this->belongsTo(Ubicacione::class, 'ubicacion_id');
    }
}