<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importamos HasMany
use Illuminate\Database\Eloquent\Relations\HasOne;

class RecepcionVehiculo extends Model
{
    use HasFactory;

    protected $table = 'recepcion_vehiculos';

    protected $guarded = ['id'];

    protected $casts = [
        'fecha_recepcion' => 'datetime',
    ];

    /**
     * Get the client associated with the vehicle reception.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Get the vehicle associated with the vehicle reception.
     */
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class);
    }

    /**
     * Get the employee who received the vehicle.
     */
    public function empleado(): BelongsTo // Añadido tipo de retorno explícito
    {
        return $this->belongsTo(Empleado::class);
    }

    /**
     * The services that belong to the vehicle reception.
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'recepcion_servicios', 'recepcion_vehiculo_id', 'servicio_id')
            ->withTimestamps();
    }

    /**
     * Get the diagnostic associated with the vehicle reception.
     */
    public function diagnosticos(): HasMany // Añadido tipo de retorno explícito
    {
        return $this->hasMany(Diagnostico::class, 'recepcion_vehiculo_id');
    }

    /**
     * Get the vehicle assignments for the vehicle reception.
     * Changed from HasOne to HasMany to allow multiple assignments.
     */
    public function asignacionVehiculos(): HasMany // CAMBIO CLAVE AQUÍ: De HasOne a HasMany
    {
        return $this->hasMany(AsignacionVehiculo::class);
    }

    /**
     * Get the user who created the vehicle reception record.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
