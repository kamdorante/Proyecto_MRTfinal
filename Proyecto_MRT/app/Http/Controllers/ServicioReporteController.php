<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsignacionVehiculo; // Necesitamos AsignacionVehiculo para la fecha de asignación
use App\Models\Servicio;           // Necesitamos Servicio para sus detalles
use Carbon\Carbon;                 // Para trabajar con fechas
use Illuminate\Contracts\View\View; // Para el tipo de retorno de la vista
use Illuminate\Support\Facades\DB; // Para construir la consulta de agregación
use Illuminate\Support\Facades\Log; // Para registrar mensajes si es necesario

class ServicioReporteController extends Controller
{
    /**
     * Muestra el reporte de los servicios más realizados.
     * Incluye filtros por rango de fechas.
     */
    public function mostPerformedServices(Request $request): View
    {
        // Validar las fechas si vienen en el request
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // Inicializamos la colección de servicios reportados como vacía por defecto
        $serviciosReporte = collect();
        // Bandera para saber si ya se realizó una búsqueda (para controlar la visibilidad de la tabla)
        $busquedaRealizada = $request->has('fecha_inicio') || $request->has('fecha_fin') || $request->has('buscar');

        // Solo realizamos la consulta y el procesamiento si se ha activado la búsqueda
        if ($busquedaRealizada) {
            // Construir la consulta para obtener los servicios más realizados.
            // Unimos asignacion_vehiculos con la tabla pivote asignacion_servicios
            // y luego con la tabla servicios.
            // Contamos las ocurrencias de cada servicio dentro del rango de fechas
            // y las agrupamos por el ID y nombre del servicio.
            $query = DB::table('asignacion_vehiculos')
                ->join('asignacion_servicios', 'asignacion_vehiculos.id', '=', 'asignacion_servicios.asignacion_vehiculo_id')
                ->join('servicios', 'asignacion_servicios.servicio_id', '=', 'servicios.id');

            // Aplicar los filtros de fecha si existen, usando fecha_asignacion
            if ($fechaInicio) {
                $query->whereDate('asignacion_vehiculos.fecha_asignacion', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                // Usar endOfDay para incluir todas las asignaciones hasta el final del día final
                $query->whereDate('asignacion_vehiculos.fecha_asignacion', '<=', Carbon::parse($fechaFin)->endOfDay());
            }

            // Seleccionar las columnas necesarias y agrupar
            $serviciosReporte = $query->select(
                    'servicios.id',
                    'servicios.nombre', // Asegúrate de que tu modelo Servicio tiene un campo 'nombre'
                    DB::raw('COUNT(servicios.id) as total_realizaciones')
                )
                ->groupBy('servicios.id', 'servicios.nombre')
                ->orderByDesc('total_realizaciones')
                ->get();
            
            // --- LÍNEA DE DEPURACIÓN CLAVE ---
            // Descomenta la siguiente línea para ver el contenido de $serviciosReporte.
            // Esto te ayudará a determinar si la consulta está devolviendo datos o si está vacía.
            // dd($serviciosReporte); 
            // --- FIN LÍNEA DE DEPURACIÓN ---

        }

        // Retornar la vista con los datos procesados y la bandera de búsqueda
        return view('servicio_realizado.index', compact('serviciosReporte', 'fechaInicio', 'fechaFin', 'busquedaRealizada'));
    }
}
