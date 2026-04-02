<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{

    use HasFactory;

    protected $guarded = ['id'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

     public function modelo():BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }

    public function recepciones(): HasMany
    {
        return $this->hasMany(RecepcionVehiculo::class);
    }


}