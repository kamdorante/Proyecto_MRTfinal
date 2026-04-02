<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Producto extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // 'modelo_id' está permitido aquí

    public function compras(): BelongsToMany
    {
        return $this->belongsToMany(Compra::class)->withTimestamps()
            ->withPivot('cantidad', 'precio_compra', 'fecha_vencimiento');
    }

    public function ventas(): BelongsToMany
    {
        return $this->belongsToMany(Venta::class)->withTimestamps()
            ->withPivot('cantidad', 'precio_venta');
    }

    public function asignacionVehiculos()
    {
        return $this->belongsToMany(AsignacionVehiculo::class, 'asignacion_productos', 'producto_id', 'asignacion_vehiculo_id')
                    ->withPivot('cantidad');
    }
    
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    public function presentacione(): BelongsTo
    {
        return $this->belongsTo(Presentacione::class);
    }

    // ¡La relación con Modelo ya está definida!
    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }

    public function inventario(): HasOne
    {
        return $this->hasOne(Inventario::class);
    }

    public function kardex(): HasMany
    {
        return $this->hasMany(Kardex::class);
    }

    protected static function booted()
    {
        static::creating(function ($producto) {
            if (empty($producto->codigo)) {
                $producto->codigo = self::generateUniqueCode();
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

    /**Accesor para obtener el codigo, nombre y presentacion del producto */
    public function getNombreCompletoAttribute(): string
    {
        return "Código: {$this->codigo} - {$this->nombre} - Presentación: {$this->presentacione->sigla}";
    }

    /**Accesor para obtener el stock total del producto (sumando todas las ubicaciones) */
    public function getTotalStockAttribute(): int
    {
        // Asegúrate de que la relación 'inventario' esté cargada si la usas aquí
        // O cambia a 'inventarios' si la relación es HasMany
        // Basado en tu código, 'inventario' es HasOne, entonces esta línea está bien:
        return $this->inventario->cantidad ?? 0; // Usar ?? 0 en caso de que no haya inventario asociado
    }
}