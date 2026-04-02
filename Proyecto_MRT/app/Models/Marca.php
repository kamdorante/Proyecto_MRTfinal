<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = ['caracteristica_id']; // Esto es correcto si 'nombre' no está en la tabla 'marcas'

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function caracteristica(): BelongsTo
    {
        return $this->belongsTo(Caracteristica::class);
    }

    // ¡NUEVA RELACIÓN! Una marca tiene muchos modelos
    public function modelos(): HasMany
    {
        return $this->hasMany(Modelo::class);
    }

    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class);
    }

    /**
     * Accesor para obtener el nombre de la marca a través de su característica asociada.
     * Permite usar $marca->nombre directamente en el Blade.
     */
    public function getNombreAttribute(): string
    {
        // Usa el operador de fusión de null (??) para evitar errores si la característica no está cargada
        // o si por alguna razón 'nombre' no existe en la característica (aunque no debería pasar si la BD está bien).
        return $this->caracteristica->nombre ?? 'N/A';
    }
}