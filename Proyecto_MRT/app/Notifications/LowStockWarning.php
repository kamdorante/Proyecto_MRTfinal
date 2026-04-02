<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Producto; // Importa tu modelo Producto
use App\Models\Inventario; // Importa tu modelo Inventario

class LowStockWarning extends Notification implements ShouldQueue // Implementa ShouldQueue
{
    use Queueable;

    protected $inventario; // Ahora pasamos el objeto Inventario
    protected $producto;   // Y también el objeto Producto relacionado para sus datos

    /**
     * Crea una nueva instancia de notificación.
     *
     * @param Inventario $inventario La entrada de inventario que tiene bajo stock.
     * @param Producto $producto El producto asociado a esa entrada de inventario.
     * @return void
     */
    public function __construct(Inventario $inventario, Producto $producto)
    {
        $this->inventario = $inventario;
        $this->producto = $producto;
    }

    /**
     * Obtiene los canales de entrega de la notificación.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        // Por ahora, solo notificaciones internas en la base de datos.
        // Si quieres correos, añade 'mail' aquí y configura tu SMTP.
        return ['database'];
    }

    /**
     * Obtiene la representación de correo de la notificación.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        // Este método solo se usa si incluyes 'mail' en el método via().
        // No lo usaremos por ahora si solo quieres notificaciones internas.
        return (new MailMessage)
                    ->subject('Alerta de Stock Bajo: ' . $this->producto->nombre)
                    ->line('¡Alerta de Stock Bajo para el producto: ' . $this->producto->nombre . '!')
                    ->line('El producto "' . $this->producto->nombre . '" (Código: ' . $this->producto->codigo . ') en la ubicación "' . $this->inventario->ubicacione->nombre . '" tiene un stock actual de ' . $this->inventario->cantidad . ' unidades.')
                    ->line('El umbral mínimo definido para esta ubicación es de ' . $this->inventario->cantidad_minima . ' unidades.')
                    ->action('Ver Detalles del Producto', url('/productos/' . $this->producto->id)) // Ajusta la URL si es necesario
                    ->line('¡Es importante reponer el stock de este producto pronto!');
    }

    /**
     * Obtiene la representación de array de la notificación (para base de datos).
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'product_id' => $this->producto->id,
            'product_name' => $this->producto->nombre,
            'product_code' => $this->producto->codigo,
            'current_stock' => $this->inventario->cantidad,
            'min_stock_threshold' => $this->inventario->cantidad_minima,
            'location_id' => $this->inventario->ubicacione->id,
            'location_name' => $this->inventario->ubicacione->nombre,
            'message' => 'El producto "' . $this->producto->nombre . '" (Código: ' . $this->producto->codigo . ') en "' . $this->inventario->ubicacione->nombre . '" tiene stock bajo. Actual: ' . $this->inventario->cantidad . ' / Mínimo: ' . $this->inventario->cantidad_minima . '.',
            'type' => 'low_stock_warning', // Tipo para diferenciar notificaciones
        ];
    }
}