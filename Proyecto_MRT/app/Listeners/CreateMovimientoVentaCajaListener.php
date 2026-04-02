<?php

namespace App\Listeners;

use App\Enums\TipoMovimientoEnum;
use App\Events\CreateVentaEvent;
use App\Models\Caja;
use App\Models\Movimiento;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CreateMovimientoVentaCajaListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CreateVentaEvent $event): void
    {
        // Find the active cash register for the authenticated user
        $caja = Caja::where('user_id', Auth::id())->where('estado', 1)->first();

        // Check if a cash register was found
        if (!$caja) {
            Log::error('No active cash register found for user ' . Auth::id());
            // Optionally, you might want to throw an exception or stop execution here
            return;
        }

        try {
            // Use the create method to create a new Movimiento record
            Movimiento::create([
                'tipo' => TipoMovimientoEnum::Venta,
                'descripcion' => 'Venta n° ' . $event->venta->numero_comprobante,
                'monto' => $event->venta->total,
                'metodo_pago' => $event->venta->metodo_pago,
                'caja_id' => $caja->id // Use the ID from the found cash register
            ]);

        } catch (Exception $e) {
            Log::error(
                'Error en el Listener CreateMovimientoventaCajaListener al crear movimiento',
                ['error' => $e->getMessage(), 'venta_id' => $event->venta->id ?? 'N/A'] // Log sale ID if available
            );
        }
    }
}
