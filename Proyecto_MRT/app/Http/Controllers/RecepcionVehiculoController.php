<?php

namespace App\Http\Controllers;

use App\Enums\TipoPersonaEnum;
use App\Http\Requests\StoreRecepcionVehiculoRequest;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\Empleado;
use App\Models\RecepcionVehiculo;
use App\Models\Servicio;
use App\Models\Vehiculo;
use App\Services\ActivityLogService;
use Illuminate\Http\Request; // Mantener Request si la usas en otros métodos del controlador
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class RecepcionVehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recepciones = RecepcionVehiculo::with(['cliente.persona', 'vehiculo.modelo.caracteristica', 'vehiculo.marca.caracteristica', 'usuario', 'empleado']) // Cargar empleado también
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('recepcionVehiculo.index', compact('recepciones'));
    }

    /**
     * Muestra el formulario para registrar una nueva recepción de vehículo.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $empleados = Empleado::all(); // Cargar todos los empleados
        $servicios = Servicio::all();
        $clientes = Cliente::with('persona')->get();
        $vehiculos = Vehiculo::with('cliente.persona', 'modelo.caracteristica', 'marca.caracteristica')->get();
        $documentos = Documento::all();
        $optionsTipoPersona = TipoPersonaEnum::cases();
        

        return view('recepcionVehiculo.create', compact('empleados', 'servicios', 'clientes', 'vehiculos', 'documentos', 'optionsTipoPersona'));
    }

    /**
     * Almacena una nueva recepción de vehículo en la base de datos.
     *
     * @param  \App\Http\Requests\StoreRecepcionVehiculoRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRecepcionVehiculoRequest $request)
    {
        try {
            $data = $request->validated();

            // Asignar el usuario autenticado (receptor)
            $data['usuario_id'] = Auth::id();
            // El empleado_id ya viene validado en $data de $request->validated()

            $data['video']= $request->has('video') ? true : false; // Convertir a booleano

            // Crear la recepción del vehículo
            $recepcion = RecepcionVehiculo::create($data);

            // Adjuntar los servicios a la recepción (relación muchos a muchos)
            // 'servicios_solicitados_ids' es el nombre del array de IDs de la vista Blade
            if ($request->has('servicios_solicitados_ids')) {
                $recepcion->servicios()->sync($request->input('servicios_solicitados_ids'));
            } else {
                // Si no se seleccionó ningún servicio, asegura que no haya servicios antiguos vinculados si es una edición
                $recepcion->servicios()->sync([]);
            }

            // Registrar la actividad
            ActivityLogService::log('Recepcion de Vehiculo registrada', 'Recepcion', $recepcion->toArray());

            return redirect()->route('recepcionVehiculos.index')->with('success', '¡Recepción de vehículo registrada exitosamente!');

        } catch (Throwable $e) {
            Log::error('Error al registrar la recepción del vehículo: ' . $e->getMessage(), [
                'error_trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            ActivityLogService::log(
                'Error al registrar Recepcion de Vehiculo',
                'Errores',
                ['error_message' => $e->getMessage(), 'request_data' => $request->all()]
            );

            return redirect()->back()->withInput()->with('error', 'Ocurrió un error al registrar la recepción. Por favor, inténtelo de nuevo.');
        }
    }

    /**
     * Display the specified resource.
     */
        public function show(RecepcionVehiculo $recepcionVehiculo)
    {
        // Cargar el modelo RecepcionVehiculo con todas sus relaciones
        $recepcionVehiculo->load([
            'cliente.persona',
            'vehiculo.modelo.caracteristica',
            'vehiculo.marca.caracteristica',
            'empleado',
            'usuario',
            'servicios', // Cargar los servicios asociados a esta recepción
            'diagnosticos' // Cargar los diagnósticos asociados a esta recepción
        ]);

        return view('recepcionVehiculo.show', compact('recepcionVehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
