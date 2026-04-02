<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Servicio;
use App\Models\Vehiculo;
use App\Models\RecepcionVehiculo;
use App\Models\AsignacionVehiculo;
use App\Models\Documento; // ¡NUEVO! Importar el modelo Documento
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class ClienteServicioReporteController extends Controller
{
    /**
     * Muestra el formulario para buscar servicios por cliente y presenta los resultados.
     */
    public function servicesByClientName(Request $request): View
    {
        // Validar los campos de búsqueda
        $request->validate([
            'client_name' => 'nullable|string|max:255',
            'numero_documento' => 'nullable|string|max:20',
            'documento_id' => 'nullable|exists:documentos,id', // ¡NUEVO! Validar el ID del tipo de documento
        ]);

        $clientName = $request->input('client_name');
        $numeroDocumento = $request->input('numero_documento');
        $documentoId = $request->input('documento_id'); // ¡NUEVO! Obtener el ID del tipo de documento
        
        $serviciosPorCliente = collect(); // Inicializamos una colección vacía
        
        // Bandera para saber si ya se realizó una búsqueda.
        // Se considera que se realizó una búsqueda si se envió un nombre, un número de documento o un tipo de documento.
        $busquedaRealizada = ($request->has('client_name') && $clientName != '') ||
                             ($request->has('numero_documento') && $numeroDocumento != '') ||
                             ($request->has('documento_id') && $documentoId != ''); // ¡NUEVO!

        // Obtener todos los tipos de documento para el select de la vista
        $tiposDocumento = Documento::all();

        // Variable para el nombre del tipo de documento seleccionado (para mostrar en la vista)
        $tipoDocumentoSeleccionadoNombre = null;
        if ($documentoId) {
            $tipoDocumentoSeleccionado = Documento::find($documentoId);
            $tipoDocumentoSeleccionadoNombre = $tipoDocumentoSeleccionado->nombre ?? 'N/A';
        }

        if ($busquedaRealizada) {
            // Construir la consulta para buscar clientes.
            // Usamos un grupo de condiciones para OR si se usan múltiples filtros.
            $clientes = Cliente::where(function ($query) use ($clientName, $numeroDocumento, $documentoId) {
                $firstCondition = true; // Para manejar el primer where/orWhere

                if ($clientName) {
                    $query->whereHas('persona', function ($q) use ($clientName) {
                        $q->where('razon_social', 'like', '%' . $clientName . '%');
                    });
                    $firstCondition = false;
                }
                
                if ($numeroDocumento) {
                    if ($firstCondition) {
                        $query->whereHas('persona', function ($q) use ($numeroDocumento) {
                            $q->where('numero_documento', 'like', '%' . $numeroDocumento . '%');
                        });
                    } else {
                        $query->orWhereHas('persona', function ($q) use ($numeroDocumento) {
                            $q->where('numero_documento', 'like', '%' . $numeroDocumento . '%');
                        });
                    }
                    $firstCondition = false;
                }

                if ($documentoId) { // ¡NUEVO!
                    if ($firstCondition) {
                        $query->whereHas('persona.documento', function ($q) use ($documentoId) {
                            $q->where('documentos.id', $documentoId);
                        });
                    } else {
                        $query->orWhereHas('persona.documento', function ($q) use ($documentoId) {
                            $q->where('documentos.id', $documentoId);
                        });
                    }
                }
            })
            ->with([
                'persona.documento', // Cargar también el tipo de documento si está relacionado
                'recepciones' => function($query) {
                    $query->with([
                        'vehiculo' => function($q_vehiculo){
                            $q_vehiculo->with('modelo'); // Cargar el modelo del vehículo
                        },
                        'asignacionVehiculos' => function($q_asignacion) {
                            $q_asignacion->with('servicios');
                        }
                    ]);
                }
            ])->get();

            // Procesar los datos para obtener una estructura más plana para la vista.
            $serviciosPorCliente = collect();

            foreach ($clientes as $cliente) {
                $clienteData = [
                    'id' => $cliente->id,
                    'razon_social' => $cliente->persona->razon_social ?? 'N/A',
                    'tipo_documento' => $cliente->persona->documento->nombre ?? 'N/A',
                    'numero_documento' => $cliente->persona->numero_documento ?? 'N/A',
                    'servicios' => collect(), // Colección para almacenar los servicios de este cliente
                ];

                foreach ($cliente->recepciones as $recepcionVehiculo) {
                    $vehiculoInfo = [
                        'placa' => $recepcionVehiculo->vehiculo->placa ?? 'N/A',
                        'modelo' => $recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    ];

                    foreach ($recepcionVehiculo->asignacionVehiculos as $asignacionVehiculo) {
                        if ($asignacionVehiculo->servicios instanceof Collection) {
                            foreach ($asignacionVehiculo->servicios as $servicio) {
                                $clienteData['servicios']->push([
                                    'id' => $servicio->id,
                                    'nombre' => $servicio->nombre,
                                    'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                    'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                    'vehiculo' => $vehiculoInfo,
                                ]);
                            }
                        }
                    }
                }
                if ($clienteData['servicios']->isNotEmpty()) {
                    $serviciosPorCliente->push($clienteData);
                }
            }
        }

        // Se pasan las nuevas variables a la vista
        return view('cliente_servicios.index', compact('serviciosPorCliente', 'clientName', 'numeroDocumento', 'documentoId', 'tiposDocumento', 'tipoDocumentoSeleccionadoNombre', 'busquedaRealizada'));
    }
}
