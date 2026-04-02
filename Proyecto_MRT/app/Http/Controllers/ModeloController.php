<?php

namespace App\Http\Controllers;

use App\Models\Modelo;
use App\Models\Marca;
use App\Models\Caracteristica;
use App\Http\Requests\StoreModeloRequest;
use App\Http\Requests\UpdateModeloRequest;
use App\Services\ActivityLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;

class ModeloController extends Controller
{
    // Agrega este constructor
    public function __construct()
    {
        // Protege todas las acciones del controlador
        $this->middleware('permission:ver-modelo')->only('index', 'show');
        $this->middleware('permission:crear-modelo')->only('create', 'store');
        $this->middleware('permission:editar-modelo')->only('edit', 'update');
        $this->middleware('permission:eliminar-modelo')->only('destroy'); // Usamos 'eliminar' para el cambio de estado
    }

    public function index(): View
    {
        $modelos = Modelo::with(['marca.caracteristica', 'caracteristica'])->latest()->get();
        return view('modelo.index', compact('modelos'));
    }

    // ... el resto de tu controlador ...

    public function verificarNombre(Request $request)
    {
        $nombre = $request->input('nombre');
        $existe = Caracteristica::where('nombre', $nombre)->exists();
        return response()->json(['disponible' => !$existe]);
    }

    /**
     * Muestra el formulario para crear un nuevo modelo.
     */
    public function create(): View
    {
        $marcas = Marca::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();
        return view('modelo.create', compact('marcas'));
    }

    /**
     * Almacena un modelo recién creado
     */
    public function store(StoreModeloRequest $request)
    {
        try {
            DB::beginTransaction();
            $caracteristica = Caracteristica::create([
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
                'estado' => 1
            ]);
            $modelo = Modelo::create([
                'caracteristica_id' => $caracteristica->id,
                'marca_id' => $request->input('marca_id'),
            ]);
            DB::commit();
            ActivityLogService::log(
                'Creación de modelo',
                'Modelos',
                [
                    'modelo_id' => $modelo->id,
                    'nombre_modelo' => $caracteristica->nombre,
                    'marca_id' => $request->input('marca_id')
                ]
            );
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '¡Modelo agregado exitosamente!',
                    'model' => [
                        'id' => $modelo->id,
                        'nombre' => $caracteristica->nombre,
                        'marca_id' => $modelo->marca_id
                    ]
                ]);
            }
            Alert::success('Éxito', 'Modelo registrado correctamente');
            return redirect()->route('modelos.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al crear el modelo', ['error' => $e->getMessage(), 'request' => $request->all()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar el modelo: ' . $e->getMessage()
                ], 500);
            }
            Alert::error('Error', 'Error al guardar el modelo: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function getModelosByMarca(Request $request)
    {
        $marcaId = $request->input('marca_id');
        $modelos = Modelo::where('modelos.marca_id', $marcaId)
            ->join('caracteristicas', 'modelos.caracteristica_id', '=', 'caracteristicas.id')
            ->select('modelos.id', 'caracteristicas.nombre as nombre')
            ->get();
        return response()->json($modelos);
    }

    /**
     * Muestra el formulario para editar el modelo especificado.
     */
    public function edit(Modelo $modelo): View
    {
        $modelo->load('caracteristica');
        $marcas = Marca::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();
        return view('modelo.edit', compact('modelo', 'marcas'));
    }

    public function update(UpdateModeloRequest $request, Modelo $modelo): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $modelo->caracteristica->update([
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
            ]);
            $modelo->update([
                'marca_id' => $request->input('marca_id'),
            ]);
            DB::commit();
            ActivityLogService::log(
                'Edición de modelo',
                'Modelos',
                [
                    'modelo_id' => $modelo->id,
                    'nombre_anterior' => $modelo->caracteristica->getOriginal('nombre'),
                    'nombre_nuevo' => $request->input('nombre'),
                    'marca_id_anterior' => $modelo->getOriginal('marca_id'),
                    'marca_id_nueva' => $request->input('marca_id')
                ]
            );
            return redirect()->route('modelos.index')->with('success', 'Modelo editado');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al editar el modelo', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return redirect()->back()->withInput()->with('error', 'Error al editar el modelo: ' . $e->getMessage());
        }
    }

    public function destroy(Modelo $modelo): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $message = '';
            $logAction = '';

            if ($modelo->caracteristica->estado == 1) {
                $modelo->caracteristica->update(['estado' => 0]);
                $message = 'Modelo desactivado';
                $logAction = 'desactivó modelo';
            } else {
                $modelo->caracteristica->update(['estado' => 1]);
                $modelo->caracteristica->update(['estado' => 1]); // Duplicado, corregir si es necesario
                $message = 'Modelo activado';
                $logAction = 'activó modelo';
            }

            DB::commit();

            ActivityLogService::log(
                $logAction,
                'Modelos',
                [
                    'modelo_id' => $modelo->id,
                    'nombre_modelo' => $modelo->caracteristica->nombre,
                    'estado_anterior' => !$modelo->caracteristica->estado,
                    'estado_nuevo' => $modelo->caracteristica->estado
                ]
            );
            return redirect()->route('modelos.index')->with('success', $message);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al cambiar el estado del modelo', ['error' => $e->getMessage(), 'modelo_id' => $modelo->id]);
            return redirect()->back()->with('error', 'No se pudo cambiar el estado del modelo: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        // ... (método show, si lo tienes implementado)
    }

    /**
     * Verifica si un nombre de modelo ya existe (para validación AJAX).
     *
     * @param   \Illuminate\Http\Request    $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkNombre(Request $request): JsonResponse
    {
        $nombre = $request->input('nombre');
        $exceptId = $request->input('except_id');

        $query = Caracteristica::where('nombre', $nombre);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }
}