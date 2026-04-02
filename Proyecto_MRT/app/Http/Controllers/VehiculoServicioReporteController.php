<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo; // Para buscar el vehículo por placa
use App\Models\RecepcionVehiculo; // Para acceder a las recepciones y de ahí a las asignaciones
use App\Models\AsignacionVehiculo; // El modelo central que contiene los servicios
use App\Models\Servicio; // Para los detalles del servicio
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection; // Para verificar el tipo de colección

class VehiculoServicioReporteController extends Controller
{
    /**
     * Muestra el formulario para buscar servicios por placa de vehículo y presenta los resultados.
     */
    public function servicesByVehiclePlate(Request $request): View
    {
        // Validar el campo de búsqueda de la placa del vehículo
        $request->validate([
            'vehicle_plate' => 'nullable|string|max:15', // Placa suele ser más corta
        ]);

        $vehiclePlate = $request->input('vehicle_plate');
        $serviciosPorVehiculo = collect(); // Inicializamos una colección vacía para los resultados

        // La búsqueda se considera realizada si se envió una placa y no está vacía
        $busquedaRealizada = $request->has('vehicle_plate') && $vehiclePlate != '';

        if ($busquedaRealizada) {
            // Buscamos vehículos por su placa y cargamos sus recepciones, asignaciones y servicios
            $vehiculos = Vehiculo::where('placa', 'like', '%' . $vehiclePlate . '%')
                ->with([
                    'recepciones' => function($query) {
                        $query->with([
                            'asignacionVehiculos' => function($q_asignacion) {
                                $q_asignacion->with('servicios'); // Cargamos los servicios de cada asignación
                            }
                        ]);
                    },
                    'modelo' // Cargamos el modelo del vehículo para mostrarlo en el reporte
                ])->get();

            // Procesar los datos para obtener una estructura plana para la vista
            foreach ($vehiculos as $vehiculo) {
                $vehiculoData = [
                    'id' => $vehiculo->id,
                    'placa' => $vehiculo->placa ?? 'N/A',
                    'modelo_nombre' => $vehiculo->modelo->nombre ?? 'N/A', // Asumiendo relación 'modelo' en Vehiculo
                    'servicios_asociados' => collect(), // Colección para los servicios de este vehículo
                ];

                foreach ($vehiculo->recepciones as $recepcionVehiculo) {
                    foreach ($recepcionVehiculo->asignacionVehiculos as $asignacionVehiculo) {
                        // Aseguramos que $asignacionVehiculo->servicios es una Collection antes de iterar
                        if ($asignacionVehiculo->servicios instanceof Collection) {
                            foreach ($asignacionVehiculo->servicios as $servicio) {
                                $vehiculoData['servicios_asociados']->push([
                                    'id' => $servicio->id,
                                    'nombre_servicio' => $servicio->nombre,
                                    'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                    'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                ]);
                            }
                        }
                    }
                }
                // Solo si el vehículo tiene servicios, lo agregamos a la colección principal
                if ($vehiculoData['servicios_asociados']->isNotEmpty()) {
                    $serviciosPorVehiculo->push($vehiculoData);
                }
            }
        }

        // CORRECCIÓN AQUÍ: Cambiamos 'reportes.vehiculo_servicios.index' a 'vehiculo_servicios.index'
        return view('vehiculo_servicios.index', compact('serviciosPorVehiculo', 'vehiclePlate', 'busquedaRealizada'));
    }
}
