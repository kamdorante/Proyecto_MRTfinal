<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado; // Para buscar al empleado
use App\Models\AsignacionVehiculo; // Para obtener las asignaciones de servicios
use App\Models\RecepcionVehiculo; // Necesario para la cadena de relaciones hasta el vehículo
use App\Models\Servicio; // Para los detalles del servicio
use App\Models\User; // Para buscar por el nombre de usuario/empleado
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection; // Para verificar el tipo de colección

class EmpleadoServicioReporteController extends Controller
{
    /**
     * Muestra el formulario para buscar servicios por empleado y presenta los resultados.
     */
    public function servicesByEmployeeName(Request $request): View
    {
        // Validar el campo de búsqueda del nombre del empleado
        $request->validate([
            'employee_name' => 'nullable|string|max:255',
        ]);

        $employeeName = $request->input('employee_name');
        $serviciosPorEmpleado = collect(); // Inicializamos una colección vacía para los resultados

        // La búsqueda se considera realizada si se envió un nombre de empleado y no está vacío
        $busquedaRealizada = $request->has('employee_name') && $employeeName != '';

        if ($busquedaRealizada) {
            // Buscamos empleados cuyo nombre de usuario (en el modelo User) coincida con la búsqueda
            $empleados = Empleado::whereHas('user', function ($query) use ($employeeName) {
                $query->where('name', 'like', '%' . $employeeName . '%');
            })
            ->with([
                'user', // Cargamos la relación de usuario para obtener el nombre del empleado
                'asignacionVehiculos' => function($query) {
                    $query->with([
                        // Para cada asignación, cargamos la recepción del vehículo para acceder al vehículo
                        'recepcionVehiculo.vehiculo.modelo', // Carga el vehículo y su modelo
                        'servicios' // Cargamos los servicios asociados a la asignación
                    ]);
                }
            ])->get();

            // Procesar los datos para obtener una estructura más plana para la vista
            // Agrupamos los servicios por empleado
            $serviciosPorEmpleado = collect();

            foreach ($empleados as $empleado) {
                $empleadoData = [
                    'id' => $empleado->id,
                    'nombre_empleado' => $empleado->user->name ?? 'N/A', // Nombre del empleado desde el modelo User
                    'servicios_realizados' => collect(), // Colección para los servicios de este empleado
                ];

                foreach ($empleado->asignacionVehiculos as $asignacionVehiculo) {
                    $vehiculoInfo = [
                        'placa' => $asignacionVehiculo->recepcionVehiculo->vehiculo->placa ?? 'N/A',
                        'modelo' => $asignacionVehiculo->recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    ];

                    // Aseguramos que $asignacionVehiculo->servicios es una Collection antes de iterar
                    if ($asignacionVehiculo->servicios instanceof Collection) {
                        foreach ($asignacionVehiculo->servicios as $servicio) {
                            $empleadoData['servicios_realizados']->push([
                                'id' => $servicio->id,
                                'nombre_servicio' => $servicio->nombre,
                                'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                'vehiculo' => $vehiculoInfo,
                            ]);
                        }
                    }
                }
                // Solo si el empleado tiene servicios, lo agregamos a la colección principal
                if ($empleadoData['servicios_realizados']->isNotEmpty()) {
                    $serviciosPorEmpleado->push($empleadoData);
                }
            }
        }

        // CORRECCIÓN AQUÍ: Cambiamos 'reportes.empleado_servicios.index' a 'empleado_servicios.index'
        return view('empleado_servicios.index', compact('serviciosPorEmpleado', 'employeeName', 'busquedaRealizada'));
    }
}
