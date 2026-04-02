<?php

namespace App\Http\Controllers;

use App\Models\Inventario; // Necesario para cargar el inventario si filtramos
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log; // Para registrar errores si los hay

class NotificationController extends Controller
{
    /**
     * Muestra una lista de todas las notificaciones del usuario autenticado.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $notifications = Auth::user()->notifications()->paginate(15); // Paginar las notificaciones
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Muestra una notificación específica y la marca como leída, luego redirige.
     *
     * @param string $id El ID de la notificación.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Contracts\View\View
     */
    public function show(string $id): RedirectResponse
    {
        try {
            $notification = Auth::user()->notifications()->where('id', $id)->firstOrFail();
            $notification->markAsRead(); // Marca la notificación como leída

            // Redirección para notificaciones de stock bajo/agotado
            if (isset($notification->data['type']) && $notification->data['type'] === 'low_stock_warning') {
                // Si la notificación es de stock bajo, redirige a la vista de inventario.
                // Si tu inventario.index puede filtrar por producto_id, puedes hacer esto:
                // return redirect()->route('inventario.index', ['producto_id' => $notification->data['product_id']])
                //                  ->with('success', 'Notificación marcada como leída. Dirigido a Inventario.');

                // Por ahora, redirigimos a la vista general de inventario,
                // ya que tu 'inventario.index' solo acepta un índice general.
                return redirect()->route('inventario.index')
                                 ->with('success', 'Notificación de stock bajo marcada como leída. Dirigido a Inventario.');
            }

            // Para otras notificaciones, simplemente redirige de vuelta o a una página genérica
            return redirect()->back()->with('success', 'Notificación marcada como leída.');

        } catch (\Exception $e) {
            Log::error('Error al mostrar/marcar notificación: ' . $e->getMessage(), ['notification_id' => $id, 'user_id' => Auth::id()]);
            return redirect()->back()->with('error', 'No se pudo procesar la notificación.');
        }
    }

    /**
     * Marca todas las notificaciones no leídas del usuario como leídas.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAllAsRead(): RedirectResponse
    {
        try {
            Auth::user()->unreadNotifications->markAsRead();
            return redirect()->back()->with('success', 'Todas las notificaciones han sido marcadas como leídas.');
        } catch (\Exception $e) {
            Log::error('Error al marcar todas las notificaciones como leídas: ' . $e->getMessage(), ['user_id' => Auth::id()]);
            return redirect()->back()->with('error', 'No se pudieron marcar todas las notificaciones como leídas.');
        }
    }
}
