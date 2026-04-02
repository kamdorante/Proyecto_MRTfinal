<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\User;
use App\Models\Cliente;
use Carbon\Carbon;

class VentaReporteController extends Controller
{
    /**
     * Muestra el formulario de búsqueda de ventas y la tabla de resultados.
     */
    public function index(Request $request)
    {
        // Validar las fechas si vienen en el request
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $ventas = collect(); // Inicializamos una colección vacía

        // Si hay fechas, procedemos a buscar las ventas
        if ($fechaInicio || $fechaFin) {
            // Se corrige la carga de la relación: 'productos.producto' cambia a 'productos'
            // porque la relación 'productos' en el modelo Venta ya devuelve objetos Producto.
            $ventas = Venta::with(['user', 'cliente', 'productos'])
                ->when($fechaInicio, function ($query, $fechaInicio) {
                    $query->whereDate('fecha_hora', '>=', $fechaInicio);
                })
                ->when($fechaFin, function ($query, $fechaFin) {
                    // Usar endOfDay para incluir todo el día final
                    $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
                })
                ->orderBy('fecha_hora', 'desc')
                ->get();
        }

        // Calcular totales para la vista (se calculan si hay resultados)
        $totalVentas = $ventas->sum('total');
        $totalMontoRecibido = $ventas->sum('monto_recibido');
        $totalVueltoEntregado = $ventas->sum('vuelto_entregado');

        // Retorna la vista con los datos (o sin ellos si no se ha buscado aún)
        return view('venta_fecha.index', compact('ventas', 'fechaInicio', 'fechaFin', 'totalVentas', 'totalMontoRecibido', 'totalVueltoEntregado'));
    }

    // EL MÉTODO "generarPdf" HA SIDO ELIMINADO DE ESTE CONTROLADOR.
    // Ahora la generación de PDF se maneja en ExportPDFController::exportPdfReporteVentas.
}