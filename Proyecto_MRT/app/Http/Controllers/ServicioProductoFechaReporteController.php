<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsignacionVehiculo;
use App\Models\RecepcionVehiculo;
use App\Models\Vehiculo;
use App\Models\Servicio;
use App\Models\Producto;
use App\Models\Empresa;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class ServicioProductoFechaReporteController extends Controller
{
    /**
     * Muestra el formulario para buscar servicios y productos por fecha y presenta los resultados.
     */
    public function servicesAndProductsByDateRange(Request $request): View
    {
        // Validar los campos de fecha
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        
        $asignacionesConDetalle = collect();

        // La búsqueda se considera realizada si se envió al menos una fecha
        $busquedaRealizada = $request->has('fecha_inicio') || $request->has('fecha_fin');

        if ($busquedaRealizada) {
            $query = AsignacionVehiculo::query()
                ->with([
                    'recepcionVehiculo.vehiculo.modelo',
                    'servicios',
                    'productos' => function($q) {
                        $q->withPivot('cantidad');
                    },
                    'empleado.user' // Para obtener el nombre del empleado
                ]);

            if ($fechaInicio) {
                $query->whereDate('fecha_asignacion', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                $query->whereDate('fecha_asignacion', '<=', Carbon::parse($fechaFin)->endOfDay());
            }

            $asignaciones = $query->orderBy('fecha_asignacion', 'desc')->get();

            foreach ($asignaciones as $asignacion) {
                if ($asignacion->servicios->isEmpty() && $asignacion->productos->isEmpty()) {
                    continue;
                }

                $detalleAsignacion = [
                    'id' => $asignacion->id,
                    'codigo' => $asignacion->codigo ?? 'N/A',
                    'descripcion_asignacion' => $asignacion->descripcion ?? 'N/A',
                    'fecha_asignacion' => $asignacion->fecha_asignacion,
                    'empleado_nombre' => $asignacion->empleado->user->name ?? 'N/A',
                    'vehiculo_placa' => $asignacion->recepcionVehiculo->vehiculo->placa ?? 'N/A',
                    'vehiculo_modelo' => $asignacion->recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    'servicios_asociados' => collect(),
                    'productos_asociados' => collect(),
                ];

                if ($asignacion->servicios instanceof Collection) {
                    foreach ($asignacion->servicios as $servicio) {
                        $detalleAsignacion['servicios_asociados']->push([
                            'id' => $servicio->id,
                            'nombre' => $servicio->nombre,
                        ]);
                    }
                }

                if ($asignacion->productos instanceof Collection) {
                    foreach ($asignacion->productos as $producto) {
                        $detalleAsignacion['productos_asociados']->push([
                            'id' => $producto->id,
                            'nombre' => $producto->nombre,
                            'cantidad' => $producto->pivot->cantidad ?? 'N/A',
                            'precio' => $producto->precio ?? 'N/A',
                        ]);
                    }
                }
                
                if ($detalleAsignacion['servicios_asociados']->isNotEmpty() || $detalleAsignacion['productos_asociados']->isNotEmpty()) {
                    $asignacionesConDetalle->push($detalleAsignacion);
                }
            }
        }

        // CORRECCIÓN AQUÍ: Cambiamos 'reportes.servicio_producto_fecha.index' a 'servicio_producto_fecha.index'
        return view('servicio_producto_fecha.index', compact('asignacionesConDetalle', 'fechaInicio', 'fechaFin', 'busquedaRealizada'));
    }
}
