<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Diagnostico extends Model
{
    use HasFactory;

    // Define los campos que se pueden asignar masivamente
    protected $fillable = [
        'recepcion_vehiculo_id',
        'empleado_id',
        'fecha_diagnostico',
        'observaciones_mecanico',
        'diagnostico_detallado',
        'acciones_propuestas',
        'kilometraje_actual',
        'estado',
        'respuesta_cliente',
    ];

    /**
     * Relación: Un diagnóstico pertenece a una recepción de vehículo.
     */
    public function recepcionVehiculo(): BelongsTo
    {
        return $this->belongsTo(RecepcionVehiculo::class, 'recepcion_vehiculo_id');
    }

    public function serviciosRecomendados(): BelongsToMany 
    {
        return $this->belongsToMany(Servicio::class, 'diagnostico_servicios', 'diagnostico_id', 'servicio_id')
            ->withTimestamps();
    }
    /**
     * Relación: Un diagnóstico es realizado por un empleado.
     */
    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }
}