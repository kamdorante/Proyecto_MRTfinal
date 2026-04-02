<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra; // Importa tu modelo Compra
use App\Models\User;   // Importa tu modelo User
use App\Models\Proveedore; // Importa tu modelo Proveedore
use App\Models\Comprobante; // Importa tu modelo Comprobante
use Carbon\Carbon; // Para trabajar con fechas
use Illuminate\Contracts\View\View; // Para el tipo de retorno de la vista

class CompraReporteController extends Controller
{
    /**
     * Muestra el formulario de búsqueda de compras y la tabla de resultados.
     */
    public function index(Request $request): View
    {
        // Validar las fechas si vienen en el request
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $compras = collect(); // Inicializamos una colección vacía

        // Si hay fechas, procedemos a buscar las compras
        if ($fechaInicio || $fechaFin) {
            // Carga las relaciones necesarias para el modelo Compra:
            // 'user' (usuario que hizo la compra)
            // 'proveedore.persona' (proveedor y su información personal/razón social)
            // 'comprobante' (tipo de comprobante de compra)
            // 'productos' (productos comprados, a través de la relación belongsToMany)
            $compras = Compra::with(['user', 'proveedore.persona', 'comprobante', 'productos'])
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
        $totalCompras = $compras->sum('total');
        $totalImpuesto = $compras->sum('impuesto');
        $totalSubtotal = $compras->sum('subtotal');

        // Retorna la vista con los datos (o sin ellos si no se ha buscado aún)
        // La vista para este reporte será 'compra_fecha.index'
        return view('compra_fecha.index', compact('compras', 'fechaInicio', 'fechaFin', 'totalCompras', 'totalImpuesto', 'totalSubtotal'));
    }
}