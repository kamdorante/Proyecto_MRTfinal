<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ajuste extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada al modelo
    protected $table = 'ajustes';

    // Campos que se pueden asignar masivamente (para seguridad)
    protected $fillable = [
        'user_id',
        'motivo',
    ];

    // Relación: Un ajuste pertenece a un usuario (quien lo creó)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un ajuste tiene muchos detalles de ajuste (cada producto ajustado en este ajuste)
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleAjuste::class);
    }
}