<?php

namespace App\Models;

use App\Enums\TipoTransaccionEnum;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;

class Kardex extends Model
{
    protected $guarded = ['id'];

    protected $table = 'kardex';

    protected $casts = [
        'tipo_transaccion' => TipoTransaccionEnum::class,
        'costo_unitario' => 'decimal:2',
    ];

    private const MARGEN_GANANCIA = 0.2;

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    /**
     * Crea un nuevo registro en el Kardex.
     * @param array $data Contiene 'producto_id', 'cantidad', 'costo_unitario', y opcionalmente 'compra_id' o 'venta_id' o 'motivo_ajuste'
     * @param TipoTransaccionEnum $tipo El tipo de transacción (Compra, Venta, Ajuste, Apertura)
     */
    public function crearRegistro(array $data, TipoTransaccionEnum $tipo): void
    {
        Log::info("Kardex::crearRegistro - Inicio para Producto ID: {$data['producto_id']}, Tipo: {$tipo->value}");
        Log::info("Kardex::crearRegistro - Datos recibidos: " . json_encode($data));

        $entrada = null;
        $salida = null;
        $saldoActual = 0;

        $ultimoRegistro = $this->where('producto_id', $data['producto_id'])
            ->latest('id')
            ->first();

        Log::info("Kardex::crearRegistro - Último registro encontrado (si existe): " . ($ultimoRegistro ? json_encode($ultimoRegistro->toArray()) : 'N/A'));

        // El saldo base para el cálculo es el saldo del último registro o 0 si no hay ninguno.
        $saldoBase = $ultimoRegistro ? $ultimoRegistro->saldo : 0;
        Log::info("Kardex::crearRegistro - Saldo base del último registro o 0: {$saldoBase}");

        // --- Lógica de cálculo de entrada/salida y saldo final ---
        if ($tipo == TipoTransaccionEnum::Apertura) {
            $entrada = $data['cantidad'];
            $saldoActual = $entrada; // En apertura, el saldo es la cantidad de entrada
            Log::info("Kardex::crearRegistro - Tipo APERTURA. Entrada: {$entrada}, Saldo Final: {$saldoActual}");
        } elseif ($tipo == TipoTransaccionEnum::Compra) {
            $entrada = $data['cantidad'];
            $saldoActual = $saldoBase + $entrada;
            Log::info("Kardex::crearRegistro - Tipo COMPRA. Entrada: {$entrada}, Saldo Final: {$saldoActual}");
        } elseif ($tipo == TipoTransaccionEnum::Venta) {
            $salida = $data['cantidad']; // La cantidad vendida siempre es positiva
            $saldoActual = $saldoBase - $salida;
            Log::info("Kardex::crearRegistro - Tipo VENTA. Salida: {$salida}, Saldo Final: {$saldoActual}");
        } elseif ($tipo == TipoTransaccionEnum::Ajuste) {
            // Para Ajuste, $data['cantidad'] puede ser positiva (aumento) o negativa (disminución).
            $cantidadAjuste = $data['cantidad']; 

            if ($cantidadAjuste > 0) { // Es un ajuste para SUMAR cantidad al stock
                $entrada = $cantidadAjuste;
                $salida = null; // Aseguramos que salida sea nulo
                $saldoActual = $saldoBase + $entrada;
                Log::info("Kardex::crearRegistro - Tipo AJUSTE (SUMA). Entrada: {$entrada}, Saldo Final: {$saldoActual}");
            } else { // Es un ajuste para RESTAR cantidad al stock
                $entrada = null; // Aseguramos que entrada sea nulo
                $salida = abs($cantidadAjuste); // La salida siempre se registra como un valor positivo
                $saldoActual = $saldoBase - $salida;
                Log::info("Kardex::crearRegistro - Tipo AJUSTE (RESTA). Salida: {$salida}, Saldo Final: {$saldoActual}");
            }
        } else {
            // Manejar tipos de transacción desconocidos o no esperados
            $saldoActual = $saldoBase; // Si no hay movimiento, el saldo es el base
            Log::warning("Kardex::crearRegistro - Tipo de transacción desconocido o no manejado: {$tipo->value}. Saldo sin cambios.");
        }
        
        Log::info("Kardex::crearRegistro - Valores finales antes de crear: Entrada: " . (isset($entrada) ? $entrada : 'NULL') . ", Salida: " . (isset($salida) ? $salida : 'NULL') . ", Saldo: {$saldoActual}");

        try {
            $this->create([
                'producto_id' => $data['producto_id'],
                'tipo_transaccion' => $tipo,
                'descripcion_transaccion' => $this->getDescripcionTransaccion($data, $tipo, isset($data['cantidad']) ? $data['cantidad'] : null),
                'entrada' => $entrada,
                'salida' => $salida,
                'saldo' => $saldoActual,
                'costo_unitario' => isset($data['costo_unitario']) ? $data['costo_unitario'] : null,
            ]);
            Log::info("Kardex::crearRegistro - Registro de Kardex creado exitosamente.");

        } catch (Exception $e) {
            Log::error('Error al crear un registro en el Kardex', [
                'error' => $e->getMessage(),
                'data' => $data,
                'tipo' => $tipo->value,
                'trace' => $e->getTraceAsString()
            ]);
            throw new Exception("No se pudo registrar en el Kardex: " . $e->getMessage());
        }
    }

    /**
     * Genera la descripción de la transacción.
     * @param array $data Datos de la transacción.
     * @param TipoTransaccionEnum $tipo Tipo de transacción.
     * @param int|float|null $cantidad_ajustada Cantidad ajustada (para ajustes).
     * @return string
     */
    private function getDescripcionTransaccion(array $data, TipoTransaccionEnum $tipo, $cantidad_ajustada = null): string
    {
        $descripcion = '';
        switch ($tipo) {
            case TipoTransaccionEnum::Apertura:
                $descripcion = 'Apertura del producto.';
                break;

            case TipoTransaccionEnum::Compra:
                $compraId = isset($data['compra_id']) ? $data['compra_id'] : 'N/A';
                $descripcion = 'Entrada de producto por la compra N° ' . $compraId;
                break;

            case TipoTransaccionEnum::Venta:
                $ventaId = isset($data['venta_id']) ? $data['venta_id'] : 'N/A';
                $descripcion = 'Salida de producto por la venta N° ' . $ventaId;
                break;

            case TipoTransaccionEnum::Ajuste:
                $motivoAjuste = isset($data['motivo_ajuste']) ? $data['motivo_ajuste'] : 'Motivo no especificado';
                if ($cantidad_ajustada !== null) {
                    if ($cantidad_ajustada > 0) {
                        $descripcion = "Ajuste de entrada (+{$cantidad_ajustada} unid.). Motivo: {$motivoAjuste}.";
                    } elseif ($cantidad_ajustada < 0) {
                        $descripcion = "Ajuste de salida (-" . abs($cantidad_ajustada) . " unid.). Motivo: {$motivoAjuste}.";
                    } else {
                        $descripcion = "Ajuste de producto (0 unid.). Motivo: {$motivoAjuste}.";
                    }
                } else {
                    $descripcion = "Ajuste de producto. Motivo: {$motivoAjuste}.";
                }
                break;
            default:
                $descripcion = "Transacción de tipo desconocido.";
                break;
        }
        return $descripcion;
    }

    public function getFechaAttribute(): string
    {
        return $this->created_at->format('d/m/Y');
    }

    public function getHoraAttribute(): string
    {
        return $this->created_at->format('h:i A');
    }

    public function getCostoTotalAttribute(): float
    {
        return $this->saldo * $this->costo_unitario;
    }

    /**
     * Obtener el precio de venta según el costo del producto.
     * @param int $producto_id
     * @return float
     */
    public function calcularPrecioVenta(int $producto_id): float
    {
        $costoUltimoRegistro = $this->where('producto_id', $producto_id)
            ->latest('id')
            ->first();

        if ($costoUltimoRegistro) {
            return $costoUltimoRegistro->costo_unitario + round($costoUltimoRegistro->costo_unitario * self::MARGEN_GANANCIA, 2);
        } else {
            Log::warning("No se encontró registro en Kardex para calcular precio de venta del producto_id: {$producto_id}");
            return 0.00;
        }
    }
}
