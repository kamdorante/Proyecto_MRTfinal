<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modelo extends Model
{
    use HasFactory;

    protected $fillable = [
        'caracteristica_id',
        'marca_id',
    ];

    
    public function caracteristica(): BelongsTo
    {
        return $this->belongsTo(Caracteristica::class);
    }

    
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class);
    }

    // esta es para obtener el nombre del modelo a través de su característica
    public function getNombreAttribute(): string
    {
        return $this->caracteristica->nombre ?? 'N/A';
    }

    // esta es para obtener la descripción del modelo a través de su característica
    public function getDescripcionAttribute(): ?string
    {
        return $this->caracteristica->descripcion;
    }

    // esta es para obtener el estado del modelo a través de su característica
    public function getEstadoAttribute(): bool
    {
        return $this->caracteristica->estado ?? false;
    }
}