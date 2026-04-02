<?php

namespace App\Models;

use App\Observers\VentaObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[ObservedBy(VentaObserver::class)]
class Venta extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(caja::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comprobante(): BelongsTo
    {
        return $this->belongsTo(Comprobante::class);
    }

    public function asignacionVehiculos()
    {
        return $this->belongsToMany(AsignacionVehiculo::class, 'asignacion_servicios', 'venta_id', 'asignacion_vehiculo_id')
                    ->withTimestamps();
    }
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class)
        ->withTimestamps()
        ->withPivot('cantidad','precio_venta');
    }

    /**
     * Obtener solo la fecha
     * @return string
     */
    public function getFechaAttribute(): string
    {
        return Carbon::parse($this->fecha_hora)->format('d-m-Y');
    }

    /**
     * Obetner solo la hora
     * @return string
     */
    public function getHoraAttribute(): string
    {
        return Carbon::parse($this->fecha_hora)->format('H:i');
    }

    /**
     * Generar el numero de venta
     */
    public function generarNumeroVenta(int $cajaId, string $tipoComprobante): string
    {
        //Determinar el prefijo sehgun el tipo de comprobnte
        $prefijo = strtoupper(substr($tipoComprobante, 0, 1)); // "B" para boleta, "F" para factura

        //obtener la ultima venta de la caja 
        $ultimaVenta = Venta::where('caja_id', $cajaId)
           ->latest('id') // Ordenar por la mas reciente
           ->first();

        //Extraer la parte numerica del numero de venta o comenzar desde el 1
        $ultimoNumero = $ultimaVenta
        ? (int) substr($ultimaVenta->numero_comprobante, 7) //"0000001" -> 1
        : 0;
        
        //incrementar  el numero
        $nuevoNumero = $ultimoNumero + 1;

        //formatear el numero de venta
        $numeroVenta = sprintf("%s%03d - %07d", $prefijo, $cajaId, $nuevoNumero);

        return $numeroVenta;
    }
    
}
