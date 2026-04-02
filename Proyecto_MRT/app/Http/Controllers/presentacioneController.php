<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCaracteristicaRequest;
use App\Http\Requests\UpdatePresentacioneRequest;
use App\Models\Caracteristica;
use App\Models\Presentacione;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;
use Throwable;

class PresentacioneController extends Controller // CamelCase recomendado para nombres de clases
{
    function __construct()
    {
        $this->middleware('permission:ver-presentacione|crear-presentacione|editar-presentacione|eliminar-presentacione', ['only' => ['index']]);
        $this->middleware('permission:crear-presentacione', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-presentacione', ['only' => ['edit', 'update']]);
        $this->middleware('permission:eliminar-presentacione', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $presentaciones = Presentacione::with('caracteristica')->latest()->get();
        return view('presentacione.index', compact('presentaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('presentacione.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCaracteristicaRequest $request) // Mantienes el Request Form para validación
    {
        try {
            DB::beginTransaction();

            $caracteristica = Caracteristica::create([
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
                'estado' => 1
            ]);

            // Asumiendo una relación OneToOne o OneToMany inversa desde Caracteristica a Presentacione
            // Si una Caracteristica TIENE UNA Presentacione, o una Caracteristica PUEDE SER una Presentacione
            // Asegúrate que en tu modelo Caracteristica tienes la relación:
            // public function presentacione() { return $this->hasOne(Presentacione::class); }
            $presentacione = $caracteristica->presentacione()->create([
                'sigla' => $request->input('sigla') // <-- NUEVO: Guardar la sigla aquí
            ]);

            DB::commit();

            // Si la petición es AJAX (viene del modal en el formulario de producto)
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '¡Presentación agregada exitosamente!',
                    'presentacion' => [ // <-- ¡CAMBIO CLAVE AQUÍ! Ahora es 'presentacion'
                        'id' => $presentacione->id,
                        'nombre' => $caracteristica->nombre // Usamos el nombre de la característica
                    ]
                ]);
            }

            // Si la petición NO es AJAX (viene del formulario propio de la Presentación)
            Alert::success('Éxito', 'Presentación registrada correctamente');
            return redirect()->route('presentaciones.index');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar la presentación: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]); // Más detalle en el log

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar la presentación: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Error', 'Error al guardar la presentación: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presentacione $presentacione): View
    {
        return view('presentacione.edit', compact('presentacione'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePresentacioneRequest $request, Presentacione $presentacione): RedirectResponse
    {
        try {
            $presentacione->caracteristica->update($request->validated());
            // $presentacione->update($request->validated()); // Esta línea podría no ser necesaria si Presentacione solo depende de Caracteristica
            // Si el modelo Presentacione tiene campos propios que se actualizan directamente, déjala.
            // Si Presentacione solo actúa como un "tipo" de Caracteristica, entonces no necesita sus propios campos actualizables aquí.

            ActivityLogService::log('Edición de presentación', 'Presentaciones', $request->validated());

            return redirect()->route('presentaciones.index')->with('success', 'Presentación editada');
        } catch (Throwable $e) {
            Log::error('Error al editar la presentación', ['error' => $e->getMessage()]);
            return redirect()->route('presentaciones.index')->with('error', 'Ups, no se logro editar la presentación');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        try {
            $presentacione = Presentacione::find($id);

            $nuevoEstado = $presentacione->caracteristica->estado == 1 ? 0 : 1;
            $presentacione->caracteristica->update(['estado' => $nuevoEstado]);
            $message = $nuevoEstado == 1 ? 'Presentacion restaurado' : 'Presentacion desactivado';

            ActivityLogService::log($message, 'Presentaciones', [
                'presentacione_id' => $id,
                'estado' => $nuevoEstado
            ]);

            return redirect()->route('presentaciones.index')->with('success', $message);
        } catch (Throwable $e) {
            Log::error('Error al deshabilitar/restaurar la presentacion', ['error' => $e->getMessage()]);
            return redirect()->route('presentaciones.index')->with('error', 'Ups, no se logro deshabilitar la presentacion');
        }
    }

    /**
     * Verifica si el nombre de una presentación ya existe.
     * Este método es crucial para la validación AJAX del formulario.
     */
    public function verificarNombre(Request $request)
    {
        $nombre = $request->input('nombre');
        // Aquí debes verificar si el nombre existe en la tabla de características,
        // ya que la presentación toma el nombre de su característica asociada.
        $existe = Caracteristica::where('nombre', $nombre)->exists();

        return response()->json(['disponible' => !$existe]);
    }
}
