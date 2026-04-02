<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AsignacionVehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'recepcion_vehiculo_id',
        'empleado_id',
        'codigo',
        'descripcion',
        'costo_total',
        'fecha_asignacion',
        'estado',
    ];

    public function recepcionVehiculo()
    {
        return $this->belongsTo(RecepcionVehiculo::class);
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'asignacion_servicios', 'asignacion_vehiculo_id', 'servicio_id')
            ->withTimestamps(); // <--- ¡Así debería quedar, sin 'cantidad' en withPivot!
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'asignacion_productos', 'asignacion_vehiculo_id', 'producto_id')
            ->withPivot('cantidad') // ¡Esta línea debe estar así!
            ->withTimestamps();
    }

    public function ventas(): BelongsToMany
    {
        return $this->belongsToMany(Venta::class, 'asignacion_servicios', 'asignacion_vehiculo_id', 'venta_id')
            ->withTimestamps();
    }
}