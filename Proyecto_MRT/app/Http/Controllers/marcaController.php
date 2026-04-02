<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCaracteristicaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use App\Models\Caracteristica;
use App\Models\Marca;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert; 

class MarcaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-marca|crear-marca|editar-marca|eliminar-marca', ['only' => ['index']]);
        $this->middleware('permission:crear-marca', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-marca', ['only' => ['edit', 'update']]);
        $this->middleware('permission:eliminar-marca', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $marcas = Marca::with('caracteristica')->latest()->get();
        return view('marca.index',compact('marcas'));
    }

    public function verificarNombre(Request $request)
    {
        $nombre = $request->input('nombre');

        $existe = Caracteristica::where('nombre', $nombre)->exists();

        return response()->json(['disponible' => !$existe]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('marca.create');
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(StoreCaracteristicaRequest $request)
    {
        try {
            DB::beginTransaction();

            $caracteristica = Caracteristica::create([
                'nombre' => $request->input('nombre'),
                'descripcion' => $request->input('descripcion'),
                'estado' => 1
            ]);

            $marca = $caracteristica->marca()->create([]);

            DB::commit();

            // Si la petición es AJAX (viene del modal en el formulario de producto)
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '¡Marca agregada exitosamente!', // Mensaje para la alerta del modal
                    'brand' => [
                        'id' => $marca->id,
                        'nombre' => $caracteristica->nombre
                    ]
                ]);
            }

            // Si la petición NO es AJAX (viene del formulario propio de la marca)
            Alert::success('Éxito', 'Marca registrada correctamente'); // Para SweetAlert
            return redirect()->route('marcas.index'); // Redirige al index de marcas

        } catch (Exception $e) {
            DB::rollBack();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar la marca: ' . $e->getMessage()
                ], 500);
            }
 
            // Si no es AJAX, redirige con error (puedes usar SweetAlert también aquí)
            Alert::error('Error', 'Error al guardar la marca: ' . $e->getMessage()); // Para SweetAlert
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
    public function edit(Marca $marca): View
    {
        return view('marca.edit',compact('marca'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMarcaRequest $request, Marca $marca): RedirectResponse
    {
        Caracteristica::where('id', $marca->caracteristica->id)
            ->update($request->validated());

        return redirect()->route('marcas.index')->with('success', 'Marca editada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $message = '';
        $marca = Marca::find($id);
        if ($marca->caracteristica->estado == 1) {
            Caracteristica::where('id', $marca->caracteristica->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Marca desactivada';
        } else {
            Caracteristica::where('id', $marca->caracteristica->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Marca restaurada';
        }

        return redirect()->route('marcas.index')->with('success', $message);
    }
}