<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use App\Models\Categoria;
use App\Models\Servicio;
use App\Services\ActivityLogService;
use App\Services\ServicioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ServicioController extends Controller
{
     protected $servicioService;

    function __construct(ServicioService $servicioService)
    {
        $this->servicioService = $servicioService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $servicios = Servicio::with(['categoria.caracteristica'])->latest()->get();
        return view('servicio.index', compact('servicios'));
    }

        public function verificarCodigo(Request $request)
    {
        $codigo = $request->input('codigo');

        // Realiza la consulta a la base de datos para verificar si el código existe
        $existe = Servicio::where('codigo', $codigo)->exists();

        // Devuelve una respuesta JSON
        return response()->json(['disponible' => !$existe]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categorias = Categoria::join('caracteristicas as c', 'categorias.caracteristica_id', '=', 'c.id')
            ->select('categorias.id as id', 'c.nombre as nombre')
            ->where('c.estado', 1)
            ->get();

         return view('servicio.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServicioRequest $request, ServicioService $servicioService): RedirectResponse
    {
        try {
            $servicioService->crearServicio($request->validated());

            ActivityLogService::log('Creacion de servicio', 'Servicios', $request->validated());
            return redirect()->route('servicios.index')->with('success', 'servicio registrado');
            
        } catch (Throwable $e) {

            Log::error('Error al crear el servicio', ['error' => $e->getMessage()]);
            return redirect()->route('servicios.index')->with('error', 'No se logro registrar el servicio');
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
    public function edit(Servicio $servicio): View
    {
         $categorias = Categoria::join('caracteristicas as c', 'categorias.caracteristica_id', '=', 'c.id')
            ->select('categorias.id as id', 'c.nombre as nombre')
            ->where('c.estado', 1)
            ->get();

        return view('servicio.edit', compact('servicio', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServicioRequest $request, Servicio $servicio): RedirectResponse
    {
      try {
        $this->servicioService->editarServicio($request->validated(), $servicio);

        ActivityLogService::log('Edicion de servicio', 'Servicios', $request->validated());
        return redirect()->route('servicios.index')->with('success', 'Servicio editado');
            
      } catch (Throwable $e) {
        Log::error('Error al editar el servicio', ['error' => $e->getMessage()]);
        return redirect()->route('servicios.index')->with('error', 'No se logro editar el servicio');

      }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $message = '';
        $servicio = Servicio::find($id);
        if ($servicio->estado == 1) {
            Servicio::where('id', $servicio->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Servicio Deshabilitado';
        } else {
            Servicio::where('id', $servicio->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Servicio restaurado';
        }

        return redirect()->route('servicios.index')->with('success', $message);
   
    }
}