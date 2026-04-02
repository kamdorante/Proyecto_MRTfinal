<?php

namespace App\Observers;

use App\Models\Inventario;
use App\Models\Kardex;
use App\Models\Producto;
use App\Models\User; // Importa el modelo de usuario para enviar la notificación
use App\Notifications\LowStockWarning; // Importa tu clase de notificación
use Illuminate\Support\Facades\Log;

class InventarioObserver
{
    /**
     * Handle the Inventario "created" event.
     * Maneja el evento "created" del modelo Inventario.
     *
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function created(Inventario $inventario): void
    {
        Log::info('Evento created en InventarioObserver para el producto ID: ' . $inventario->producto_id);

        // Actualizar el estado del producto (tu lógica existente)
        $updated = Producto::where('id', $inventario->producto_id)
            ->update([
                'estado' => 1
            ]);
        Log::info('Resultado de la actualización del estado: ' . $updated);

        // --- Lógica de Notificación de Stock Bajo ---
        // Carga la relación 'producto' y 'ubicacione' si no están ya cargadas
        $inventario->loadMissing(['producto', 'ubicacione']);

        // Verifica si el stock actual está por debajo o igual al mínimo establecido
        // y que el stock sea mayor a 0 para notificar 'bajo' y no 'agotado' por defecto en el 'created'
        if ($inventario->cantidad > 0 && $inventario->cantidad <= $inventario->cantidad_minima) {
            $this->sendLowStockNotification($inventario);
        }
        // --- Fin de Lógica de Notificación ---
    }

    /**
     * Handle the Inventario "updated" event.
     * Maneja el evento "updated" del modelo Inventario.
     *
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function updated(Inventario $inventario): void
    {
        // No necesitamos actualizar el estado aquí, ya que se hace en el evento 'created' (tu lógica existente)

        // --- Lógica de Notificación de Stock Bajo ---
        // Solo enviamos la notificación si la 'cantidad' ha cambiado.
        if ($inventario->isDirty('cantidad')) {
            // Carga la relación 'producto' y 'ubicacione' si no están ya cargadas
            $inventario->loadMissing(['producto', 'ubicacione']);

            // Verificar si el stock actual está por debajo o igual al mínimo
            // Y que el stock actual sea MAYOR que 0 (para alertar "bajo", no "agotado" si el threshold es 0)
            if ($inventario->cantidad > 0 && $inventario->cantidad <= $inventario->cantidad_minima) {
                // Opcional: Evitar notificaciones repetidas si el stock ya estaba bajo.
                // Notificamos SOLO si el stock ANTERIOR era MAYOR al umbral mínimo,
                // lo que significa que acaba de cruzar el umbral.
                if ($inventario->getOriginal('cantidad') > $inventario->cantidad_minima) {
                    $this->sendLowStockNotification($inventario);
                }
            }
            // Lógica para stock agotado (si la cantidad llega a 0)
            else if ($inventario->cantidad === 0 && $inventario->getOriginal('cantidad') > 0) {
                // Usamos la misma notificación, pero puedes adaptar el mensaje en la clase LowStockWarning
                // para indicar que está agotado.
                $this->sendLowStockNotification($inventario, true); // Pasamos un flag para indicar que está agotado
            }
        }
        // --- Fin de Lógica de Notificación ---
    }

    /**
     * Handle the Inventario "saved" event.
     * Maneja el evento "saved" del modelo Inventario.
     *
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function saved(Inventario $inventario): void
    {
        $producto = Producto::findOrfail($inventario->producto_id);
        $kardex = new Kardex();

        $producto->update([
            'precio' => $kardex->calcularPrecioVenta($producto->id)
        ]);
    }

    /**
     * Handle the Inventario "deleted" event.
     * Maneja el evento "deleted" del modelo Inventario.
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function deleted(Inventario $inventario): void
    {
        // Tu lógica existente
    }

    /**
     * Handle the Inventario "restored" event.
     * Maneja el evento "restored" del modelo Inventario.
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function restored(Inventario $inventario): void
    {
        // Tu lógica existente
    }

    /**
     * Handle the Inventario "force deleted" event.
     * Maneja el evento "force deleted" del modelo Inventario.
     * @param  \App\Models\Inventario  $inventario
     * @return void
     */
    public function forceDeleted(Inventario $inventario): void
    {
        // Tu lógica existente
    }

    /**
     * Método auxiliar para enviar la notificación de stock bajo.
     *
     * @param Inventario $inventario La instancia de Inventario que disparó la notificación.
     * @param bool $isOutOfStock Opcional. Si es verdadero, indica que el stock ha llegado a 0.
     * @return void
     */
    protected function sendLowStockNotification(Inventario $inventario, bool $isOutOfStock = false): void
    {
        // Quiénes deben recibir la notificación? Los usuarios con el rol "administrador".
        // Asumimos que tu modelo User tiene el trait HasRoles de Spatie.
        $adminUsers = User::role('administrador')->get();

        // Si el stock está agotado, puedes cambiar el mensaje o el tipo de notificación.
        $notificationMessage = $isOutOfStock
            ? 'El producto "' . $inventario->producto->nombre . '" (Código: ' . $inventario->producto->codigo . ') en "' . $inventario->ubicacione->nombre . '" ¡SE HA AGOTADO!.'
            : 'El producto "' . $inventario->producto->nombre . '" (Código: ' . $inventario->producto->codigo . ') en "' . $inventario->ubicacione->nombre . '" tiene stock bajo. Actual: ' . $inventario->cantidad . ' / Mínimo: ' . $inventario->cantidad_minima . '.';

        // Envía la notificación a cada administrador
        foreach ($adminUsers as $admin) {
            // Pasamos el objeto Inventario y su Producto asociado a la notificación.
            // La notificación usará esta información para construir el mensaje.
            // Creamos una nueva instancia de la notificación y le pasamos el Inventario y Producto.
            $notification = new LowStockWarning($inventario, $inventario->producto);
            // Si quieres personalizar el mensaje para stock agotado dentro de la notificación,
            // puedes pasar el flag $isOutOfStock a la notificación, o modificar el 'message'
            // del array toArray() directamente aquí antes de enviarla.
            // Para simplicidad, la clase LowStockWarning ya está configurada para manejar el mensaje general.
            $admin->notify($notification);
        }
    }
}
