<?php

namespace App\Http\Controllers;

use App\Enums\TipoPersonaEnum;
use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdateProveedoreRequest;
use App\Models\Documento;
use App\Models\Persona;
use App\Models\Proveedore;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request; // Importar la clase Request
use Illuminate\Http\JsonResponse; // Importar la clase JsonResponse
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class proveedorController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-proveedore|crear-proveedore|editar-proveedore|eliminar-proveedore', ['only' => ['index']]);
        $this->middleware('permission:crear-proveedore', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-proveedore', ['only' => ['edit', 'update']]);
        $this->middleware('permission:eliminar-proveedore', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $proveedores = Proveedore::with('persona.documento')->latest()->get();
        return view('proveedore.index',compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $documentos = Documento::all();
        $optionsTipoPersona = TipoPersonaEnum::cases();
        return view('proveedore.create',compact('documentos','optionsTipoPersona'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StorePersonaRequest $request
     * @return RedirectResponse|JsonResponse // El retorno puede ser RedirectResponse o JsonResponse
     */
    public function store(StorePersonaRequest $request): RedirectResponse|JsonResponse
    {
        try {
            DB::beginTransaction(); // Inicia una transacción de base de datos

            // Crea la nueva Persona con los datos validados
            $persona = Persona::create($request->validated());
            // Asocia la Persona creada con un Proveedor (asumiendo una relación one-to-one o one-to-many)
            $persona->proveedore()->create([]); // Asegúrate que 'proveedore' es el nombre de la relación en tu modelo Persona

            DB::commit(); // Confirma la transacción

            // Registra la actividad de creación del proveedor
            ActivityLogService::log('Creacion de proveedor', 'Proveedores', $request->validated());

            // Si la solicitud es AJAX, devuelve una respuesta JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proveedor registrado con éxito.',
                    'proveedor' => [
                        'id' => $persona->id, // ID del nuevo proveedor
                        'razon_social' => $persona->razon_social, // Nombre o razón social del proveedor para mostrar en el select
                    ]
                ], 201); // Código de estado HTTP 201 (Created)
            }

            // Si no es una solicitud AJAX, redirige como lo hacías antes
            return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado');

        } catch (Throwable $e) {
            DB::rollBack(); // Revierte la transacción en caso de error

            Log::error('Error al crear al proveedor', ['error' => $e->getMessage()]);

            // Si la solicitud es AJAX, devuelve una respuesta JSON con el error
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se logró registrar al Proveedor. Intente de nuevo.',
                    'errors' => [] // Puedes añadir errores más específicos aquí si es necesario
                ], 500); // Código de estado HTTP 500 (Internal Server Error)
            }

            // Si no es una solicitud AJAX, redirige con un mensaje de error
            return redirect()->route('proveedores.index')->with('error', 'No se logro registrar al Proveedor');
        }
    }

    /**
     * Verifica si un número de documento ya existe en la base de datos.
     * Utilizado por el script AJAX del modal para validación en tiempo real.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkDocumento(Request $request): JsonResponse
    {
        $numeroDocumento = $request->query('numero_documento');

        // Si no se proporciona un número de documento, devuelve una respuesta de error
        if (!$numeroDocumento) {
            return response()->json(['exists' => false, 'message' => 'Número de documento no proporcionado.'], 400);
        }

        // Busca si el número de documento ya existe en el modelo Persona
        // Asegúrate de que 'numero_documento' es el nombre correcto de la columna en tu tabla 'personas'
        $exists = Persona::where('numero_documento', $numeroDocumento)->exists();

        // Devuelve una respuesta JSON indicando si el documento existe
        return response()->json(['exists' => $exists]);
    }
    

    // ... el resto de tus métodos (show, edit, update, destroy)
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedore $proveedore): View
    {
        $proveedore->load('persona.documento');
        $documentos = Documento::all();
        return view('proveedore.edit',compact('proveedore','documentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProveedoreRequest $request, Proveedore $proveedore): RedirectResponse
    {
        try{
            $proveedore->persona->update($request->validated());
            ActivityLogService::log('Edición de proveedor', 'Proveedores', $request->validated());

            return redirect()->route('proveedores.index')->with('success', 'Proveedor editado');
        }catch(Throwable $e) {

            Log::error('Error al editar al proveedor', ['error' => $e->getMessage()]);

            return redirect()->route('proveedores.index')->with('error', 'Ups, no se logro editar al proveedor');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        try {
            $persona = Persona::findOrfail($id);

            $nuevoEstado = $persona->estado ==1 ? 0 : 1;
            $persona->update(['estado' => $nuevoEstado]);
            $message = $nuevoEstado == 1 ? 'Proveedor restaurado' : 'Proveedor desactivado';

            ActivityLogService::log($message, 'Proveedores', [
                'persona_id' => $id,
                'estado' => $nuevoEstado
            ]);


        return redirect()->route('proveedores.index')->with('success', $message);
        } catch(Throwable $e) {

            Log::error('Error al deshabilitar/restaurar al proveedor', ['error' => $e->getMessage()]);

            return redirect()->route('proveedores.index')->with('error', 'Ups, no se logro deshabilitar al proveedor');
        }



    }
}