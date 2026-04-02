<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosticoRequest;
use App\Http\Requests\UpdateDiagnosticoRequest;
use App\Models\AsignacionVehiculo;
use App\Models\Diagnostico;
use App\Models\Empleado;
use App\Models\RecepcionVehiculo;
use App\Models\Servicio;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class DiagnosticoController extends Controller
{
    /**
     * Muestra una lista de los diagnósticos.
     */
    public function index()
    {
        $diagnosticos = Diagnostico::with([
            'recepcionVehiculo.cliente.persona',
            'recepcionVehiculo.vehiculo.marca.caracteristica',
            'recepcionVehiculo.vehiculo.modelo.caracteristica',
            'empleado',
            'serviciosRecomendados'
        ])->latest()->get();

        return view('diagnostico.index', compact('diagnosticos'));
    }

    /**
     * Muestra el formulario para crear un nuevo recurso de diagnóstico.
     * Puede recibir un recepcion_id para preseleccionar una recepción.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $preselectedRecepcionId = $request->query('recepcion_id');
        $preselectedRecepcion = null;

        $recepciones = RecepcionVehiculo::where('estado', 1)
            ->whereDoesntHave('diagnosticos')
            ->with([
                'cliente.persona',
                'vehiculo.marca.caracteristica',
                'vehiculo.modelo.caracteristica',
                'servicios'
            ])->get();

        if ($preselectedRecepcionId) {
            $preselectedRecepcion = $recepciones->firstWhere('id', $preselectedRecepcionId);
            if (!$preselectedRecepcion) {
                $checkExistingRecepcion = RecepcionVehiculo::find($preselectedRecepcionId);
                if ($checkExistingRecepcion && $checkExistingRecepcion->diagnosticos->isNotEmpty()) {
                    Log::warning("El recepcion_id={$preselectedRecepcionId} solicitado para preseleccionar ya tiene un diagnóstico asociado y fue omitido de la lista.");
                } else {
                    Log::warning("El recepcion_id={$preselectedRecepcionId} solicitado para preseleccionar no se encontró o no cumple las condiciones de filtro.");
                }
                $preselectedRecepcion = null;
            }
        }

        $empleados = Empleado::all();
        $servicios = Servicio::all();

        return view('diagnostico.create', compact('recepciones', 'empleados', 'servicios', 'preselectedRecepcion'));
    }

    /**
     * Almacena un nuevo recurso de diagnóstico en el almacenamiento.
     *
     * @param  \App\Http\Requests\StoreDiagnosticoRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreDiagnosticoRequest $request)
    {
        // *** MENSAJE DE LOG CLARO PARA IDENTIFICAR EL MÉTODO STORE ***
        Log::info('*** INICIANDO MÉTODO STORE DE DIAGNOSTICO (CREACIÓN) ***');
        Log::info('Datos del Request (antes de validación): ', $request->all());

        try {
            $diagnostico = Diagnostico::create($request->except('servicios_solicitados_ids'));
            Log::info('Diagnóstico creado con ID: ' . $diagnostico->id);

            if ($request->has('servicios_solicitados_ids') && is_array($request->input('servicios_solicitados_ids'))) {
                $serviciosRecomendadosIds = $request->input('servicios_solicitados_ids');
                Log::info('IDs de servicios recomendados a adjuntar: ', $serviciosRecomendadosIds);
                $diagnostico->serviciosRecomendados()->attach($serviciosRecomendadosIds);
                Log::info('Servicios recomendados adjuntados correctamente.');
            } else {
                Log::info('No se seleccionaron servicios recomendados para adjuntar.');
            }

            $recepcion = RecepcionVehiculo::find($diagnostico->recepcion_vehiculo_id);
            if ($recepcion) {
                // $recepcion->estado = 2; // Ejemplo: 'Diagnosticada'
                // $recepcion->save();
                Log::info("Estado de RecepcionVehiculo ID {$recepcion->id} actualizado (si se aplica la lógica de negocio).");
            }

            ActivityLogService::log(
                'Creación de diagnóstico de vehículo',
                'Diagnósticos',
                $diagnostico->toArray()
            );
            Log::info('Actividad de registro de diagnóstico logueada.');

            return redirect()->route('diagnosticos.index')->with('success', 'Diagnóstico registrado con éxito.');
        } catch (Throwable $e) {
            Log::error('Error al registrar el diagnóstico: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            ActivityLogService::log(
                'Error al registrar diagnóstico',
                'Errores',
                ['error_message' => $e->getMessage(), 'request_data' => $request->all()]
            );

            return redirect()->back()->withInput()->with('error', 'No se logró registrar el diagnóstico. Por favor, inténtelo de nuevo. Si el problema persiste, contacte a soporte.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Diagnostico  $diagnostico
     * @return \Illuminate\View\View
     */
    public function show(Diagnostico $diagnostico)
    {
        $diagnostico->load([
            'recepcionVehiculo.cliente.persona',
            'recepcionVehiculo.vehiculo.modelo.caracteristica',
            'recepcionVehiculo.vehiculo.marca.caracteristica',
            'recepcionVehiculo.servicios',
            'empleado',
            'serviciosRecomendados'
        ]);

        return view('diagnostico.show', compact('diagnostico'));
    }

     public function showInModal(Diagnostico $diagnostico) // Aquí Laravel automáticamente inyecta el Diagnostico
    {
        // Muy Importante: Cargar las relaciones necesarias para tu vista
        $diagnostico->load([
            'empleado', // Asumiendo que empleado es una relación y persona es una relación de empleado
            'recepcionVehiculo.cliente.persona',
            'recepcionVehiculo.vehiculo.marca.caracteristica',
            'recepcionVehiculo.vehiculo.modelo.caracteristica',
            'recepcionVehiculo.servicios',
            'serviciosRecomendados'
        ]);

         

        return view('diagnostico.show_modal_content', compact('diagnostico'));
    }

    /**
     * Muestra el formulario para editar el recurso de diagnóstico especificado.
     *
     * @param  \App\Models\Diagnostico  $diagnostico
     * @return \Illuminate\View\View
     */
    public function edit(Diagnostico $diagnostico)
    {
        $diagnostico->load([
            'recepcionVehiculo.cliente.persona',
            'recepcionVehiculo.vehiculo.modelo.caracteristica',
            'recepcionVehiculo.vehiculo.marca.caracteristica',
            'recepcionVehiculo.servicios',
            'empleado',
            'serviciosRecomendados'
        ]);

        $servicios = Servicio::all();

        $diagnosticoServiciosJson = $diagnostico->serviciosRecomendados->map(function ($service) {
            return [
                'id' => $service->id,
                'nombre' => $service->nombre,
                'precio' => (float) $service->precio_estimado
            ];
        })->toJson();

        $recepcion = $diagnostico->recepcionVehiculo;

        return view('diagnostico.edit', compact('diagnostico', 'servicios', 'recepcion', 'diagnosticoServiciosJson'));
    }

    /**
     * Actualiza el recurso de diagnóstico especificado en el almacenamiento.
     *
     * @param  \App\Http\Requests\UpdateDiagnosticoRequest  $request
     * @param  \App\Models\Diagnostico  $diagnostico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateDiagnosticoRequest $request, Diagnostico $diagnostico)
    {
        // *** MENSAJE DE LOG CLARO PARA IDENTIFICAR EL MÉTODO UPDATE ***
        Log::info('*** INICIANDO MÉTODO UPDATE DE DIAGNOSTICO (EDICIÓN) ***');
        Log::info('Datos del Request (antes de validación): ', $request->all());

        try {
            $validatedData = $request->validated();

            $diagnostico->update([
                'acciones_propuestas' => $validatedData['acciones_propuestas'] ?? null,
                'respuesta_cliente' => $validatedData['respuesta_cliente'] ?? null,
                'estado' => $validatedData['estado'],
            ]);
            Log::info('Campos de diagnóstico actualizados (acciones_propuestas, respuesta_cliente, estado).');

            if (isset($validatedData['servicios_solicitados_ids']) && is_array($validatedData['servicios_solicitados_ids'])) {
                $diagnostico->serviciosRecomendados()->sync($validatedData['servicios_solicitados_ids']);
                Log::info('Servicios recomendados actualizados correctamente a: ', $validatedData['servicios_solicitados_ids']);
            } else {
                $diagnostico->serviciosRecomendados()->sync([]);
                Log::info('No se seleccionaron servicios recomendados en la petición, desasociando todos los existentes.');
            }

            ActivityLogService::log(
                'Actualización de diagnóstico de vehículo',
                'Diagnósticos',
                $diagnostico->toArray()
            );
            Log::info('Actividad de actualización de diagnóstico logueada.');

            return redirect()->route('diagnosticos.show', $diagnostico->id)->with('success', '¡Diagnóstico actualizado con éxito!');
        } catch (Throwable $e) {
            Log::error('Error al actualizar el diagnóstico: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            ActivityLogService::log(
                'Error al actualizar diagnóstico',
                'Errores',
                ['error_message' => $e->getMessage(), 'request_data' => $request->all()]
            );

            return redirect()->back()->withInput()->with('error', 'No se logró actualizar el diagnóstico. Por favor, inténtelo de nuevo. Si el problema persiste, contacte a soporte.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // ...
    }
}
