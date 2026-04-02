<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

       public function recepcionVehiculos(): BelongsToMany
    {
        return $this->belongsToMany(RecepcionVehiculo::class, 'recepcion_servicios', 'servicio_id', 'recepcion_vehiculo_id');
    }

      public function diagnostico(): BelongsToMany
    {
        return $this->belongsToMany(Diagnostico::class, 'diagnostico_servicios', 'servicio_id', 'diagnostico_id');
    }

      public function asignacionVehiculos(): BelongsToMany
    {
        return $this->belongsToMany(AsignacionVehiculo::class, 'asignacion_servicios', 'servicio_id', 'asignacion_vehiculo_id');
    }

     protected static function booted()
    {
        static::creating(function ($servicio) {
            if (empty($servicio->codigo)) {
                $servicio->codigo = self::generateUniqueCode();
            }
        });
    }

    private static function generateUniqueCode(): string
    {
        do {
            $code = str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (self::where('codigo', $code)->exists());

        return $code;
    }

    /**Accesor para obtener el codigo, nombre del servicio */

    public function getNombreCompletoAttribute(): string
    {
        return "Código: {$this->codigo} - {$this->nombre}";
    }
}
